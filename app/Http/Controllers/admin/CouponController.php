<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\GiftCardCategory;

class CouponController extends Controller
{
   public function coupons()
   {
      $coupons = Coupon::orderBy('created_at', 'desc')->get();
      return view('admin.coupons.index',compact('coupons'));
   }

   public function couponAdd()
   {
      $products = Product::get();
      $ProductCategory = ProductCategory::get();
      $giftCards = GiftCardCategory::orderBy('product_title')->get();
      $giftCardCategory = ProductCategory::where('slug', 'gift-card')->first();
      return view('admin.coupons.add',compact('products','ProductCategory','giftCards','giftCardCategory'));
   }

   public function couponSave(CouponRequest $request)
   {
      $productsId =(isset($request->products) && !empty($request->products)) ? implode(',',$request->products) : null;
      $product_category =(isset($request->product_category) && !empty($request->product_category)) ? implode(',',$request->product_category) : null;

      $gift_card_ids = null;
      if (isset($request->gift_cards) && !empty($request->gift_cards)) {
          if (in_array('all', (array)$request->gift_cards)) {
              $gift_card_ids = 'all';
          } else {
              $gift_card_ids = implode(',', (array)$request->gift_cards);
          }
      }

      if ($request->coupon_type == '0' && $request->minimum_spend <= $request->amount) {
        return redirect()->back()->withInput()->with(['minimum_amount' => 'Minimum amount must be greater than the discount amount.']);
      }

      if ($request->coupon_type == '1') {
         if($request->amount > 100){
            return redirect()->back()->withInput()->with(['percent_error' => 'Percentage cannot be greater than 100.']);
         }
      }

      $rule_enabled = $request->has('rule_enabled') ? 1 : 0;
      $rule_apply_slug = null;
      $rule_rest_discount_type = null;
      if ($rule_enabled && $product_category) {
         $ids = is_array($request->product_category) ? $request->product_category : explode(',', $product_category);
         $firstId = is_array($ids) ? ($ids[0] ?? null) : $ids;
         if ($firstId) {
            $cat = ProductCategory::find($firstId);
            if ($cat) {
               $rule_apply_slug = $cat->slug ?? (string)$cat->id;
            }
         }
         $rule_rest_discount_type = $request->coupon_type === '1' ? 'percent' : ($request->coupon_type === '0' ? 'amount' : null);
      }

      Coupon::create([
         'code'=>$request->code,'type'=>$request->coupon_type,'amount'=>$request->amount,'minimum_spend'=>$request->minimum_spend,'maximum_spend'=>$request->maximum_spend,'start_date'=>$request->start_date,'end_date'=>$request->end_date,'products'=>$productsId,'product_category'=>$product_category,'auto_applied'=>$request->auto_applied,'use_limit'=>$request->use_limit,'qty' => $request->bulk_qty,
         'is_gift_card' => $request->has('is_gift_card') ? '1' : '0',
         'gift_card_ids' => $gift_card_ids,
         'rule_enabled' => $rule_enabled,
         'rule_apply_slug' => $rule_apply_slug,
         'rule_leave_first' => $request->has('rule_leave_first') ? 1 : 0,
         'rule_rest_discount_type' => $rule_rest_discount_type,
         'rule_rest_discount_value' => ($rule_enabled && $rule_rest_discount_type !== null) ? $request->amount : null,
      ]);
      return redirect()->route('coupons-list')->with('success', 'Coupon created successfully!');
   }

   public function couponShow($id)
   {
      $products = Product::get();
      $coupon_detail = Coupon::whereId($id)->first();
      $ProductCategory = ProductCategory::get();
      $giftCards = GiftCardCategory::orderBy('product_title')->get();
      $giftCardCategory = ProductCategory::where('slug', 'gift-card')->first();

      // dd($coupon_detail);

      return view('admin.coupons.edit', compact('coupon_detail','products','ProductCategory','giftCards','giftCardCategory'));
   }

   public function couponUpdate(Request $request)
   {
      // dd($request->all());
      $productsId =(isset($request->products) && !empty($request->products)) ? implode(',',$request->products) : null;
      $product_category =(isset($request->product_category) && !empty($request->product_category)) ? implode(',',$request->product_category) : null;

      $gift_card_ids = null;
      if (isset($request->gift_cards) && !empty($request->gift_cards)) {
          if (in_array('all', (array)$request->gift_cards)) {
              $gift_card_ids = 'all';
          } else {
              $gift_card_ids = implode(',', (array)$request->gift_cards);
          }
      }

      if ($request->coupon_type == '0' && $request->minimum_spend <= $request->amount) {
        return redirect()->back()->with(['minimum_amount' => 'Minimum amount must be greater than the discount amount.']);
      }

      if ($request->coupon_type == '1') {
         if($request->amount > 100){
            return redirect()->back()->with(['percent_error' => 'Percentage cannot be greater than 100.']);
         }
      }

      $rule_enabled = $request->has('rule_enabled') ? 1 : 0;
      $rule_apply_slug = null;
      $rule_rest_discount_type = null;
      if ($rule_enabled && $product_category) {
         $ids = is_array($request->product_category) ? $request->product_category : explode(',', $product_category);
         $firstId = is_array($ids) ? ($ids[0] ?? null) : $ids;
         if ($firstId) {
            $cat = ProductCategory::find($firstId);
            if ($cat) {
               $rule_apply_slug = $cat->slug ?? (string)$cat->id;
            }
         }
         $rule_rest_discount_type = $request->coupon_type === '1' ? 'percent' : ($request->coupon_type === '0' ? 'amount' : null);
      }

      Coupon::whereId($request->coupon_id)->update([
         'code'=>$request->code,'type'=>$request->coupon_type,'amount'=>$request->amount,'minimum_spend'=>$request->minimum_spend,'maximum_spend'=>$request->maximum_spend,'start_date'=>$request->start_date,'end_date'=>$request->end_date,'products'=>$productsId,'auto_applied'=>$request->auto_applied,'use_limit'=>$request->use_limit,'product_category'=>$product_category,'qty' => $request->bulk_qty,
         'is_gift_card' => $request->has('is_gift_card') ? '1' : '0',
         'gift_card_ids' => $gift_card_ids,
         'rule_enabled' => $rule_enabled,
         'rule_apply_slug' => $rule_apply_slug,
         'rule_leave_first' => $request->has('rule_leave_first') ? 1 : 0,
         'rule_rest_discount_type' => $rule_rest_discount_type,
         'rule_rest_discount_value' => ($rule_enabled && $rule_rest_discount_type !== null) ? $request->amount : null,
      ]);
      
      return redirect()->route('coupons-list')->with('success', 'Coupon updated successfully!');
   }

   public function couponDistroy($id)
   {
      $coupon_detail = Coupon::whereId($id)->delete();
      return redirect()->route('coupons-list')->with('success','Coupon is deleted successfully');
   }

   public function couponUpdateStatus(Request $request){
      Coupon::where('id', $request->coupon_id)->update(['is_active' => $request->checkedValue]);
      return response()->json(['error' => false, 'message' => 'Status updated successfully.','checked' =>$request->checkedValue]);
   }
}
