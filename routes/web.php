<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\BlogsController;
use App\Http\Controllers\admin\MonthlyEditionsController;
use App\Http\Controllers\admin\ShadowsMonthlySettingsController;
use App\Http\Controllers\admin\PagesController;
use App\Http\Controllers\admin\ProductsController;
use App\Http\Controllers\admin\PhotoForSaleController;
use App\Http\Controllers\admin\GiftCardController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\admin\VariationsController;
use App\Http\Controllers\admin\BrandAmbassadorController;

use App\Http\Controllers\PagesController as BasePagesController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\admin\ShippingController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\HandCraftController;
use App\Http\Controllers\admin\TestPrintController;
use App\Http\Controllers\admin\NewsletterController;
use App\Http\Controllers\admin\SalePopupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\ShippingController as FrontendShippingController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/test', [UserController::class, 'index'])->name('test');


Route::get('/download-pdf', [BasePagesController::class, 'downloadPDF'])->name('download.pdf');

Route::get('/sitemap.xml', function () {
    return response()->file(public_path('sitemap.xml'));
});

Route::get('/llms.txt', function () {
    return response()->file(public_path('llms.txt'), [
        'Content-Type' => 'text/plain; charset=utf-8'
    ]);
});

Route::get('/preview-giftcard-email', function (\Illuminate\Http\Request $request) {
    $type = $request->get('type', '');
    $isChristmas = $request->has('is_christmas') ? (bool)$request->is_christmas : ($type === 'christmas');
    $isBirthday = $request->has('is_birthday') ? (bool)$request->is_birthday : ($type === 'birthday');

    if ($isChristmas) {
        $defaultMessage = "Merry Christmas, Mum!\nChoose a favourite photo and turn it into something lovely.\nLove, Alysha";
        $defaultImage = 'assets/images/christmas-egift-card-email.png';
        $defaultTitle = 'A Little Christmas Joy';
    } elseif ($isBirthday) {
        $defaultMessage = "Happy Birthday!\nChoose something special and make it your own.\nLove, Alysha";
        $defaultImage = 'assets/admin/uploads/categories/Dusty blue birthday eGift card (1).png-1793685680.png';
        $defaultTitle = 'Birthday Gift Card';
    } else {
        $defaultMessage = "A little something, just for you.\nChoose something special and make it your own.\nLove, Alysha";
        $defaultImage = 'assets/admin/uploads/categories/Refined eGift card with ivory lettering.png-1793683410.png';
        $defaultTitle = 'eGift Card';
    }

    $sampleData = [
        'from' => $request->get('from', 'Alysha'),
        'amount' => $request->get('amount', '50.00'),
        'message' => $request->get('message', $defaultMessage),
        'code' => $request->get('code', 'SAMPLE-ONLY'),
        'image' => $request->get('image', $defaultImage),
        'is_christmas' => $isChristmas,
        'is_birthday' => $isBirthday,
        'card_title' => $request->get('card_title', $defaultTitle),
        'reciept_email' => $request->get('send_to', ''),
        'expiry_date' => \Carbon\Carbon::now()->addYears(3)->format('d/m/Y'),
        'expiry_date_formatted' => \Carbon\Carbon::now()->addYears(3)->format('d F Y'),
        'is_sample' => true,
    ];

    if ($request->has('send_to') && filter_var($request->send_to, FILTER_VALIDATE_EMAIL)) {
        \Illuminate\Support\Facades\Mail::to($request->send_to)->send(new \App\Mail\Order\GiftCardMail($sampleData));
        $backParam = $isChristmas ? '?type=christmas' : ($isBirthday ? '?type=birthday' : '');
        return "Test email successfully sent to " . e($request->send_to) . "! <br><br><a href='" . url('/preview-giftcard-email' . $backParam) . "'>&larr; Back to preview</a>";
    }

    return view('mail.order.giftcardmail', ['order' => $sampleData]);
});

Route::get('/preview-christmas-giftcard-email', function (\Illuminate\Http\Request $request) {
    return redirect('/preview-giftcard-email?type=christmas');
});

Route::prefix('admin')->group(function () {

    Route::get('/login',[AuthController::class,'login'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('admin.login.post');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard',[AuthController::class,'dashboard'])->name('admin.dashboard');
        Route::post('/admin-logout', [AuthController::class, 'logout'])->name('admin-logout');
        Route::get('set-index',[AuthController::class,'setIndex'])->name('admin.index');
        Route::resource('/pages',PagesController::class);
        Route::resource('/blogs',BlogsController::class);
        Route::post('/monthly-editions/upload-image', [MonthlyEditionsController::class, 'uploadImage'])->name('monthly-editions.upload-image');
        Route::resource('/monthly-editions', MonthlyEditionsController::class);
        Route::get('/shadows-monthly-settings', [ShadowsMonthlySettingsController::class, 'edit'])->name('shadows-monthly-settings.edit');
        Route::put('/shadows-monthly-settings', [ShadowsMonthlySettingsController::class, 'update'])->name('shadows-monthly-settings.update');
        Route::get('/generate-blog-pdf/{blog}',[BlogsController::class,'generateBlogPDF'])->name('generate-blog-pdf');

        Route::get('/product-categories',[ProductsController::class,'productCategory'])->name('product-categories-list');
        Route::get('/product-categories-add',[ProductsController::class,'productCategoryAdd'])->name('product-categories-add');
        Route::post('/product-categories-save',[ProductsController::class,'productCategorySave'])->name('product-categories-save');
        Route::get('/product-categories-show/{category_id}',[ProductsController::class,'productCategoryShow'])->name('product-categories-show');
        Route::post('/product-categories-update',[ProductsController::class,'productCategoryUpdate'])->name('product-categories-update');
        Route::delete('/product-categories-delete/{category_id}',[ProductsController::class,'productCategoryDistroy'])->name('product-categories-delete');

        Route::get('/products',[ProductsController::class,'products'])->name('product-list');
        Route::get('/product-add',[ProductsController::class,'productAdd'])->name('product-add');
        Route::post('/product-save',[ProductsController::class,'productSave'])->name('product-save');
        Route::get('/product-show/{slug}',[ProductsController::class,'productShow'])->name('product-show');
        Route::post('/product-update',[ProductsController::class,'productUpdate'])->name('product-update');
        Route::delete('/product-delete/{product_id}',[ProductsController::class,'productDistroy'])->name('product-delete');
        Route::post('/product-order-update', [ProductsController::class, 'updateProductOrder'])->name('product-order-update');



        Route::prefix('test-print')->group(function () {
            Route::get('/products', [TestPrintController::class, 'products'])->name('test-print-product-list');
            Route::get('/product-add', [TestPrintController::class, 'productAdd'])->name('test-print-product-add');
            Route::post('/product-save', [TestPrintController::class, 'productSave'])->name('test-print-product-save');
            Route::get('/product-show/{cat_id}', [TestPrintController::class, 'productShow'])->name('test-print-product-show');
            Route::post('/product-update', [TestPrintController::class, 'productUpdate'])->name('test-print-product-update');
            Route::delete('/product-delete/{product_id}', [TestPrintController::class, 'productDistroy'])->name('test-print-product-delete');
            Route::get('/get-products', [TestPrintController::class, 'getProudcts'])->name('get-products');
        });

        Route::get('/photos-for-sale-categories',[PhotoForSaleController::class,'productCategory'])->name('photos-for-sale-categories-list');
        Route::get('/photos-for-sale-categories-add',[PhotoForSaleController::class,'productCategoryAdd'])->name('photos-for-sale-categories-add');
        Route::post('/photos-for-sale-categories-save',[PhotoForSaleController::class,'productCategorySave'])->name('photos-for-sale-categories-save');
        Route::get('/photos-for-sale-categories-show/{category_id}',[PhotoForSaleController::class,'productCategoryShow'])->name('photos-for-sale-categories-show');
        Route::post('/photos-for-sale-categories-update',[PhotoForSaleController::class,'productCategoryUpdate'])->name('photos-for-sale-categories-update');
        Route::delete('/photos-for-sale-categories-delete/{category_id}',[PhotoForSaleController::class,'productCategoryDistroy'])->name('photos-for-sale-categories-delete');

        Route::get('/photos-for-sale-products',[PhotoForSaleController::class,'products'])->name('photos-for-sale-product-list');
        Route::get('/photos-for-sale-product-add',[PhotoForSaleController::class,'productAdd'])->name('photos-for-sale-product-add');
        Route::post('/photos-for-sale-product-save',[PhotoForSaleController::class,'productSave'])->name('photos-for-sale-product-save');
        Route::get('/photos-for-sale-product-show/{slug}',[PhotoForSaleController::class,'productShow'])->name('photos-for-sale-product-show');
        Route::post('/photos-for-sale-product-update',[PhotoForSaleController::class,'productUpdate'])->name('photos-for-sale-product-update');
        Route::delete('/photos-for-sale-product-delete/{product_id}',[PhotoForSaleController::class,'productDistroy'])->name('photos-for-sale-product-delete');

        Route::get('/gift-card',[GiftCardController::class,'giftCard'])->name('gift-card-list');
        Route::get('/gift-card-add',[GiftCardController::class,'giftCardAdd'])->name('gift-card-add');
        Route::post('/gift-card-save',[GiftCardController::class,'giftCardSave'])->name('gift-card-save');
        Route::get('/gift-card-show/{category_id}',[GiftCardController::class,'giftCardShow'])->name('gift-card-show');
        Route::post('/gift-card-update',[GiftCardController::class,'giftCardUpdate'])->name('gift-card-update');
        Route::delete('/gift-card-delete/{category_id}',[GiftCardController::class,'giftCardDistroy'])->name('gift-card-delete');

        Route::get('/hand-craft',[HandCraftController::class,'products'])->name('hand-craft-list');
        Route::get('/hand-craft-product-add',[HandCraftController::class,'productAdd'])->name('hand-craft-product-add');
        Route::post('/hand-craft-product-save',[HandCraftController::class,'productSave'])->name('hand-craft-product-save');
        Route::get('/hand-craft-product-show/{slug}',[HandCraftController::class,'productShow'])->name('hand-craft-product-show');
        Route::post('/hand-craft-product-update',[HandCraftController::class,'productUpdate'])->name('hand-craft-product-update');
        Route::delete('/hand-craft-product-delete/{product_id}',[HandCraftController::class,'productDistroy'])->name('hand-craft-product-delete');



        Route::get('/hand-craft-categories',[HandCraftController::class,'productCategory'])->name('hand-craft-categories-list');
        Route::get('/hand-craft-categories-add',[HandCraftController::class,'productCategoryAdd'])->name('hand-craft-categories-add');
        Route::post('/hand-craft-categories-save',[HandCraftController::class,'productCategorySave'])->name('hand-craft-categories-save');
        Route::post('/hand-craft-categories-update',[HandCraftController::class,'productCategoryUpdate'])->name('hand-craft-categories-update');
        Route::get('/hand-craft-categories-show/{category_id}',[HandCraftController::class,'productCategoryShow'])->name('hand-craft-categories-show');
        Route::delete('/hand-craft-categories-delete/{category_id}',[HandCraftController::class,'productCategoryDistroy'])->name('hand-craft-categories-delete');

        Route::get('/coupons',[CouponController::class,'coupons'])->name('coupons-list');
        Route::get('/coupon-add',[CouponController::class,'couponAdd'])->name('coupon-add');
        Route::post('/coupon-save',[CouponController::class,'couponSave'])->name('coupon-save');
        Route::get('/coupon-show/{id}', [CouponController::class, 'couponShow'])->name('coupon-show');
        Route::post('/coupon-update',[CouponController::class,'couponUpdate'])->name('coupon-update');
        Route::delete('/coupon-delete/{id}',[CouponController::class,'couponDistroy'])->name('coupon-delete');
        Route::get('/coupon-update-status',[CouponController::class,'couponUpdateStatus'])->name('coupon-update-status');

        Route::get('/shipping',[ShippingController::class,'shipping'])->name('shipping-list');
        Route::get('/shipping-add',[ShippingController::class,'shippingAdd'])->name('shipping-add');
        Route::post('/shipping-save',[ShippingController::class,'shippingSave'])->name('shipping-save');
        Route::get('/shipping-show/{id}', [ShippingController::class, 'shippingShow'])->name('shipping-show');
        Route::post('/shipping-update',[ShippingController::class,'shippingUpdate'])->name('shipping-update');
        Route::post('/shipping-status-update',[ShippingController::class,'updateStatus'])->name('shipping-status-update');

        Route::get('/orders',[OrderController::class,'index'])->name('orders-list');
        Route::get('/order-detail/{order_number}',[OrderController::class,'orderDetail'])->name('order-detail');
        Route::get('/search-orders', [OrderController::class, 'search'])->name('orders.search');
        Route::get('/export-orders', [OrderController::class, 'exportOrders'])->name('orders.export');
        Route::get('/download-order-zip/{order_id}', [OrderController::class, 'downloadOrderzip'])->name('download-order-zip');
        Route::post('/update-order',[OrderController::class,'updateOrder'])->name('update-order');
        Route::get('/refund-order/{order_id}',[OrderController::class,'refundOrder'])->name('refund-order');
        Route::post('/add-note',[OrderController::class,'addNote'])->name('add-note');

        Route::get('sizes',[VariationsController::class,'sizes'])->name('sizes-list');
        Route::get('size-add',[VariationsController::class,'addSize'])->name('size-add');
        Route::post('size-save',[VariationsController::class,'saveSize'])->name('size-save');
        Route::post('edit-size-save',[VariationsController::class,'saveEditSize'])->name('edit-size-save');
        Route::delete('size-delete/{id}',[VariationsController::class,'deleteSize'])->name('size-delete');
        Route::get('size-edit/{id}',[VariationsController::class,'editSize'])->name('size-edit');

        Route::get('size-types',[VariationsController::class,'sizesType'])->name('size-types-list');
        Route::get('size-type-add',[VariationsController::class,'addSizeType'])->name('size-type-add');
        Route::post('size-type-save',[VariationsController::class,'saveSizeType'])->name('size-type-save');
        Route::delete('size-type-delete/{id}',[VariationsController::class,'deleteSizeType'])->name('size-type-delete');
        Route::get('size-type-edit/{id}',[VariationsController::class,'editSizeType'])->name('size-type-edit');
        Route::post('edit-size-type-save',[VariationsController::class,'editSizeTypeSave'])->name('edit-size-type-save');
        Route::get('news-letter',[NewsletterController::class,'allNewsLetter'])->name('news-letter');
        Route::get('news-letter-add',[NewsletterController::class,'addNewsLetter'])->name('news-letter-add');
        Route::post('news-letter-add',[NewsletterController::class,'saveNewsLetter'])->name('news-letter-save');
        Route::get('news-letter-update-status',[NewsletterController::class,'updateStatus'])->name('news-letter-update-status');
        Route::delete('/news-letter-delete/{id}',[NewsletterController::class,'newsletterDistroy'])->name('news-letter-delete');
        Route::get('news-letter-edit/{id}',[NewsletterController::class,'editnewsletter'])->name('news-letter-edit');
        Route::post('news-letter-edit-save',[NewsletterController::class,'newsletterUpdateStatus'])->name('news-letter-edit-save');

        Route::prefix('sale')->group(function () {
            Route::get('/popup', [SalePopupController::class, 'index'])->name('popup-index');
            Route::get('/add-sale-popup', [SalePopupController::class, 'addSalePopup'])->name('add-sale-popup');
            Route::post('/add-sale-popup-save', [SalePopupController::class, 'addSalePopupSave'])->name('add-sale-popup-save');
            Route::get('/sale-popup-update-status', [SalePopupController::class, 'salePopupUpdateStatus'])->name('sale-popup-update-status');
            Route::get('/edit-popup-show/{id}', [SalePopupController::class, 'editPopupShow'])->name('edit-popup-show');
            Route::post('/edit-sale-popup-save', [SalePopupController::class, 'editSalePopupSave'])->name('edit-sale-popup-save');
            Route::delete('/sale-popup-delete/{id}', [SalePopupController::class, 'salePopupDelete'])->name('sale-popup-delete');
        });
        Route::prefix('ambassador')->group(function () {
            Route::get('/', [BrandAmbassadorController::class, 'index'])->name('brand.index');
            Route::get('/request', [BrandAmbassadorController::class, 'request'])->name('brand.requests');
            Route::post('/{id}/approve', [BrandAmbassadorController::class, 'approve'])->name('admin.ambassador.approve');
            Route::post('/{id}/reject', [BrandAmbassadorController::class, 'reject'])->name('admin.ambassador.reject');

        });



    });
});

Route::get('/forgot-password',[LoginController::class,'forgotPassword'])->name('forgot-password');
Route::get('/email-verify',[LoginController::class,'emailVerify'])->name('email.verify');
Route::post('/email-verification',[LoginController::class,'emailVerification'])->name('email-verification');
Route::post('/reset-password-save',[LoginController::class,'resetPasswordSave'])->name('reset-password-save');
Route::get('/password-reset', [LoginController::class, 'resetPasswordForm'])->name('password.reset');
Route::post('/forgot-save',[LoginController::class,'forgotSave'])->name('forgot-save');
Route::get('/blog-detail/{slug}',[BasePagesController::class,'blogDetail'])->name('blog-detail');
Route::get('/blogs', [BasePagesController::class, 'blogs'])->name('blogs');
Route::get('/shadows-monthly', [BasePagesController::class, 'shadowsMonthly'])->name('shadows-monthly');
Route::get('/shadows-monthly/{slug}', [BasePagesController::class, 'monthlyEditionDetail'])->name('shadows-monthly.edition');

Route::post('/send-quote',[BasePagesController::class,'sendQuote'])->name('send-quote');
Route::get('/our-products/photos-for-sale/{slug?}',[BasePagesController::class,'PhotosForSale'])->name('photos-for-sale');

Route::get('/our-products/hand-craft/{slug?}',[BasePagesController::class,'handCraft'])->name('hand-craft');
Route::get('/our-products/hand-craft-details/{slug?}',[BasePagesController::class,'handCraftDetails'])->name('hand-craft-details');

Route::get('/our-products/photos-for-sale-details/{slug?}',[BasePagesController::class,'PhotosForSaleDetails'])->name('photos-for-sale-details');
Route::get('/our-products/gift-card',[BasePagesController::class,'giftCard'])->name('gift-card');
Route::get('/our-products/gift-card-detail/{slug}',[BasePagesController::class,'giftCard_detail'])->name('gift-card-detail');
Route::get('/our-products/bulkprints',[BasePagesController::class,'bulkprints'])->name('bulkprints');
Route::get('bulkprints-product/{slug}',[BasePagesController::class,'bulkprints_details'])->name('bulkprints-product');
Route::get('/faq',[BasePagesController::class,'accordion'])->name('faq');

Route::post('/user-register',[LoginController::class,'registerUser'])->name('user-register');
Route::post('/user-login',[LoginController::class,'login'])->name('user-login');
Route::get('/user-logout',[LoginController::class,'logout'])->name('user-logout');
Route::post('/shop-upload-image',[ShopController::class,'uploadImage'])->name('shop-upload-image');
Route::get('/shop-upload-image-csrf-refresh',[ShopController::class,'uploadImageCsrfRefresh'])->name('shop-upload-image-csrf-refresh');
Route::get('/shop-detail',[ShopController::class,'shopDetail'])->name('shop-detail');
Route::post('/shop-shipping-country',[ShopController::class,'setShopShippingCountry'])->name('shop-shipping-country');
Route::post('/products-by-category',[ShopController::class,'getProductsBycategory'])->name('products-by-category');
Route::get('/wedding-packages-list',[ShopController::class,'getWeddingPackagesList'])->name('wedding-packages-list');
Route::post('/wedding-package-frames',[ShopController::class,'getWeddingPackageFrames'])->name('wedding-package-frames');
Route::get('/wedding-packages-json',[ShopController::class,'getWeddingPackagesJson'])->name('wedding-packages-json');
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('add-to-cart');
Route::get('/cart', [CartController::class, 'cart'])->name('cart')->middleware('checkout');
Route::get('/remove-from-cart/{product_id}', [CartController::class, 'removeFromCart'])->name('remove-from-cart');
Route::post('/clear-cart/', [CartController::class, 'clearCart'])->name('clear-cart');
Route::post('/apply-coupon', [CartController::class, 'applyCoupon'])->name('apply-coupon');
Route::post('/check-gift-card-coupon', [CartController::class, 'checkGiftCardCoupon'])->name('check-gift-card-coupon');
Route::post('/apply-gift-card', [CartController::class, 'applyGiftCard'])->name('apply-gift-card');
Route::post('/order-type', [CartController::class, 'orderType'])->name('order-type');
Route::post('/shutter-point', [CartController::class, 'shutterPoint'])->name('shutter-point');


/*** Photographer Brand Ambassador  */
Route::get('/apply-form', [AmbassadorController::class, 'applyForm'])->name('apply-form');
Route::post('/apply-form', [AmbassadorController::class, 'saveForm'])->name('apply-form.post');
Route::get('/shadows-pro-circle-photographers', [AmbassadorController::class, 'featuredPhotographers'])->name('shadows-pro-circle-photographers');
Route::get('/shadows-pro-circle', [AmbassadorController::class, 'photographerBrandAmbassador'])->name('shadows-pro-circle');
Route::redirect('/photographer-brand-ambassador', '/', 301);



Route::get('/reset-coupon', [CartController::class, 'resetCoupon'])->name('reset-coupon');
Route::get('/reset-gift-card', [CartController::class, 'resetGiftCard'])->name('reset-gift-card');

// August 2025 Promotion Email Route
Route::post('/august-promotion/send-email', [UserController::class, 'augustPromotionEmail'])->name('august.promotion.email');

Route::post('/billing-details',[CartController::class,'billingDetails'])->name('billing-details');
Route::post('/update-cart', [CartController::class, 'updateCart'])->name('update-cart');
Route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout')->middleware('checkout');
Route::post('/create-customer', [PaymentController::class, 'createCustomer']);

Route::post('/free-order', [PaymentController::class, 'freeOrderCheckout'])->name('free_order.checkout');



Route::post('/charge-customer', [PaymentController::class, 'chargeCustomer']);
Route::get('/thank-you/{order_id}', [PaymentController::class,'thankyou'])->name('thankyou');
Route::get('/promotions', [BasePagesController::class, 'promotions'])->name('promotions');
Route::get('/promotion-detail/{slug}', function ($slug) {
    $decoded = urldecode($slug);
    if (
        str_contains($decoded, 'unsubscribe') ||
        str_contains($decoded, 'update_profile') ||
        str_contains($decoded, '{') ||
        str_contains($decoded, '}')
    ) {
        return redirect()->away(request()->getSchemeAndHttpHost() . '/', 301);
    }
    return app(BasePagesController::class)->promotionDetail($slug);
})->where('slug', '.*')->name('promotion-detail');

// Redirect legacy /index.php/... URLs
Route::any('/index.php/{any?}', function ($any = null) {
    $rootUrl = request()->getSchemeAndHttpHost() . '/';
    if (empty($any)) {
        return redirect()->away($rootUrl, 301);
    }
    $decoded = urldecode($any);
    if (
        str_contains($decoded, 'unsubscribe') ||
        str_contains($decoded, 'update_profile') ||
        str_contains($decoded, '{') ||
        str_contains($decoded, '}')
    ) {
        return redirect()->away($rootUrl, 301);
    }
    return redirect()->away($rootUrl . ltrim($any, '/'), 301);
})->where('any', '.*');

Route::middleware(['myAccount'])->group(function () {
    Route::get('/my-account', [MyAccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-account/ambassador', [AmbassadorController::class, 'ambassador'])->name('ambassador');

    Route::get('/my-account/blog', [AmbassadorController::class, 'blog'])->name('ambassador.blog');
    Route::get('/my-account/blog/create', [AmbassadorController::class, 'create'])->name('ambassador.blog.create');
    Route::post('/my-account/blog/save', [AmbassadorController::class, 'save'])->name('ambassador.blog.save');
    Route::get('/my-account/blog/{id}', [AmbassadorController::class, 'viewBlog'])->name('ambassador.blog.view');
    Route::post('/my-account/blog/{id}', [AmbassadorController::class, 'saveBlog'])->name('ambassador.blog.update');
    Route::post('/my-account/blog/{blog}', [AmbassadorController::class, 'saveBlog'])->name('ambassador.blog.destroy');


    Route::get('/my-account/orders', [MyAccountController::class, 'orders'])->name('orders');
    Route::get('/my-account/downloads', [MyAccountController::class, 'downloads'])->name('downloads');
    Route::get('/my-account/address', [MyAccountController::class, 'address'])->name('address');
    Route::get('/my-account/payment-method', [MyAccountController::class, 'payment_method'])->name('payment-method');
    Route::get('/my-account/account-details', [MyAccountController::class, 'account_details'])->name('account-details');
    Route::get('/my-account/my-coupons', [MyAccountController::class, 'my_coupons'])->name('my-coupons');
    Route::get('/my-account/view-order/{order_id}', [MyAccountController::class, 'view_order'])->name('view-order');
    Route::get('/my-account/add-address/{slug}', [MyAccountController::class, 'addAddress'])->name('add-address');
    Route::post('/my-account/save-address', [MyAccountController::class, 'saveAddress'])->name('save-address');
    Route::get('/my-account/edit-address/{slug}', [MyAccountController::class, 'editAddress'])->name('edit-address');
    Route::post('/my-account/edit-save-address', [MyAccountController::class, 'editSaveAddress'])->name('edit-save-address');
    Route::post('/my-account/account-details-save', [MyAccountController::class, 'saveAccountDetails'])->name('account-details-save');

    Route::post('/my-account/update-pic', [MyAccountController::class, 'updateProfilePic'])->name('profile.update-pic');
});

Route::get('/home2',[BasePagesController::class,'pages2']);

Route::prefix('afterpay')->group(function () {
    Route::post('/checkout', [PaymentController::class, 'afterPayCheckout'])->name('afterPay.checkout');
    Route::get('/success', [PaymentController::class, 'afterpaySuccess'])->name('checkout.success');
    Route::get('/cancel', [PaymentController::class, 'afterpayCancel'])->name('checkout.cancel');
    Route::get('/order/success', [PaymentController::class, 'orderSuccess'])->name('order.success');
});

// Cart Shipping Routes (Re-added)
Route::prefix('cart-shipping')->group(function () {
    Route::post('/calculate', [FrontendShippingController::class, 'calculateShipping'])->name('cart-shipping.calculate');
Route::post('/calculate-per-category', [FrontendShippingController::class, 'calculateShippingPerCategory'])->name('cart-shipping.calculate-per-category');
Route::post('/calculate-total-shipping', [FrontendShippingController::class, 'calculateTotalShipping'])->name('cart-shipping.calculate-total');
Route::post('/save-shipping-session', [FrontendShippingController::class, 'saveShippingSession'])->name('cart-shipping.save-session');
Route::post('/clear-shipping-session', [FrontendShippingController::class, 'clearShippingSession'])->name('cart-shipping.clear-session');
    Route::post('/quantity-options', [FrontendShippingController::class, 'getShippingForQuantity'])->name('cart-shipping.quantity-options');
    Route::get('/tiers', [FrontendShippingController::class, 'getShippingTiers'])->name('cart-shipping.tiers');
    Route::post('/update-selection', [FrontendShippingController::class, 'updateShippingSelection'])->name('cart-shipping.update-selection');
    Route::post('/clear-selection', [FrontendShippingController::class, 'clearShippingSelection'])->name('cart-shipping.clear-selection');
    Route::get('/get-session-shipping', [FrontendShippingController::class, 'getSessionShipping'])->name('cart-shipping.get-session');
    Route::get('/get-cart-items', [FrontendShippingController::class, 'getCartItems'])->name('cart-shipping.get-cart-items');
});

// Cart total route
Route::get('/cart/get-updated-total', [CartController::class, 'getUpdatedTotal'])->name('cart.get-updated-total');

Route::get('/test-cart', function() {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $cart = \App\Models\Cart::where('user_id', \Illuminate\Support\Facades\Auth::user()->id)->with('items.product')->first();
    } else {
        $cart = \App\Models\Cart::where('session_id', \Illuminate\Support\Facades\Session::getId())->with('items.product')->first();
    }
    
    return response()->json([
        'cart_exists' => !empty($cart),
        'items_count' => $cart ? $cart->items->count() : 0,
        'items' => $cart ? $cart->items->map(function($item) {
            return [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'product_type' => $item->product_type,
                'is_test_print' => $item->is_test_print
            ];
        }) : []
    ]);
});

// 301 Permanent Redirects for SEO
$seoRedirects = [
    // SEO Audit 404 Redirects
    'our-products/scrapbook-prints' => '/our-products/scrapbook-page-printing',
    'blog-detail/the-paper-and-canvas-we-use-at-shadows-' => '/shop',
    'blog-detail/the-paper-and-canvas-we-use-at-shadows' => '/shop',
    'our-products/prints-enlargements' => '/our-products/photo-enlargements',
    'product/10x-10-prints-with-4mm-white-border' => '/our-products/photo-prints',

    // Category & Core Redirects
    'product-category/hand-craft' => '/our-products/hand-craft',
    'product-category/bulkprints/scrapbook-prints' => '/our-products/scrapbook-page-printing',
    'product-category/posters-panoramics' => '/our-products',
    'order-prints' => '/shop',
    'upload-your-photos' => '/shop',
    'gift-card-balance' => '/our-products/gift-card',
    'my-account/lost-password' => '/forgot-password',
    'product/5x-8-prints' => '/our-products',
    'product/5x5-prints' => '/our-products',
    'product/12x-12-prints' => '/our-products/gift-card',
    'product/12x-18-prints' => '/',
    'thank-you' => '/',
    'testimonials' => '/',
    'saved-projects-2' => '/',

    // Specific legacy / hash URLs
    'ZmeRMBauf' => '/our-products',
    'G0tllrWHW' => '/',
    'zwh/VysQR' => '/',
    'a3W3ra0kW' => '/',
    'gSuJ1p6H8' => '/',
    'mqVPaEQM' => '/',
    'mqVPaEQM+' => '/',
    '0pBqdpJqZ' => '/',
    'vdvmrxUl0' => '/',
    'uCDV17Esz' => '/',
    'cBQm00AAA' => '/',
    'NfFCzmtkv' => '/',
    '8IoU3r+jX' => '/',
    '8IoU3r jX' => '/',
    '8IoU3r%20jX' => '/',
    '8IoU3rjX' => '/',
    '8loU3r+jX' => '/',
    '8loU3r jX' => '/',
    '8loU3r%20jX' => '/',
    '8loU3rjX' => '/',
    'B+TcKfs9f' => '/',
    'B TcKfs9f' => '/',
    'B%20TcKfs9f' => '/',
    'BTcKfs9f' => '/',
    'cdn-cgi/l/email-protection' => '/',
    'home' => '/',

    // Specific legacy date URLs from audit
    'april-17-2023-1' => '/',
    'june-12-2022-7' => '/',
    'may-15-2023-1' => '/',
    'december-13-2022-6' => '/',
    'august-29-2022-3' => '/',
    'june-12-2022-16' => '/',
    'april-11-2023-14' => '/',
    'january-10-2023-1' => '/',
    'july-15-2022-2' => '/',
    'june-11-2022-5' => '/',
    'december-11-2022-2' => '/',
    'may-13-2023-4' => '/',
    'june-10-2022-2' => '/',
    'january-17-2023-1' => '/',
    'june-15-2022-2' => '/',
    'june-5-2022-6' => '/',
    'june-8-2022-3' => '/',
    'june-11-2022-19' => '/',
    'june-9-2022-7' => '/',
    'may-30-2023-4' => '/',
    'december-13-2022-2' => '/',
    'june-13-2022-6' => '/',
    'may-13-2023-1' => '/',
    'june-15-2022-7' => '/',
    'august-11-2022-3' => '/',
    'june-12-2022-15' => '/',
    'june-15-2022-3' => '/',
    'december-12-2022-4' => '/',
    'may-30-2023-3' => '/',
    'may-23-2023-2' => '/',
    'december-6-2022-2' => '/',
    'september-14-2022-3' => '/',
    'may-30-2023-1' => '/',
    'january-17-2023-2' => '/',
    'june-29-2023-1' => '/',
    'june-8-2022-1' => '/',
    'june-8-2022-5' => '/',
    'june-10-2022-5' => '/',
    'june-10-2022-18' => '/',
    'june-10-2022-3' => '/',
    'december-11-2022-7' => '/',
    'june-12-2022-19' => '/',
    'june-12-2022-5' => '/',
    'may-13-2023-5' => '/',
    'april-19-2023-1' => '/',
    'september-14-2022-1' => '/',
    'august-29-2022-2' => '/',
    'june-12-2022-4' => '/',
    'june-11-2022-3' => '/',
    'june-10-2022-15' => '/',
    'july-17-2023-1' => '/',
    'june-11-2022-11' => '/',
    'april-11-2023-13' => '/',
    'june-10-2022-1' => '/',
    'june-9-2022-1' => '/',
];

foreach ($seoRedirects as $oldUrl => $newUrl) {
    Route::permanentRedirect($oldUrl, $newUrl);
}

// Regex route to catch any legacy date patterns like `month-day-year-id`
Route::get('/{legacyDateSlug}', function () {
    return redirect('/', 301);
})->where('legacyDateSlug', '^(january|february|march|april|may|june|july|august|september|october|november|december)-\d{1,2}-\d{4}(-\d+)?$');

Route::permanentRedirect('/testimonial/{slug?}', '/');
Route::get('/shop-upload-image', function () {
    return redirect('/shop', 301);
});

// GET-only 301 redirects for crawled POST endpoints & bot/legacy URLs (preserves POST routes)
$redirectRoot = function () {
    return redirect()->away(request()->getSchemeAndHttpHost() . '/', 301);
};
Route::get('/august-promotion/send-email', $redirectRoot);
Route::get('/user-login', $redirectRoot);
Route::get('/user-register', $redirectRoot);
Route::get('/add-to-cart', $redirectRoot);
Route::get('/check-gift-card-coupon', $redirectRoot);
Route::get('/ProfessionalPhotoPrintingDeliveredAustralia-Wide', $redirectRoot);
Route::get('/roverclk/{any?}', $redirectRoot)->where('any', '.*');
Route::get('/roverimp/{any?}', $redirectRoot)->where('any', '.*');
Route::get('/{gt}', $redirectRoot)->where('gt', '(>|%3E|%3e)');

Route::get('/more-info', [BasePagesController::class, 'moreInfo'])->name('more-info');
Route::get('/photo-printing-guide', function () {
    $page_info = \App\Models\Page::where('slug', 'fun-facts')->with('pageSections')->first();
    $page_content = ($page_info && !empty($page_info->pageSections))
        ? json_decode($page_info->pageSections['content'], true)
        : [];
    $page_content['slug'] = 'fun-facts';
    $page_content['meta_title'] = 'Photo Printing Guide | Shadows Affordable Memories';
    $page_content['meta_description'] = $page_content['meta_description'] ?? 'Helpful advice on preparing your photographs for printing, colour profiles, resolution, cropping, white borders and scrapbook pages.';
    return view('front-end.fun-facts', compact('page_content', 'page_info'));
})->name('photo-printing-guide');
Route::permanentRedirect('/fun-facts', '/photo-printing-guide');
Route::get('/faqs', [BasePagesController::class, 'accordion'])->name('faqs');
Route::permanentRedirect('/faq', '/faqs');

// Optional standalone prototype: Design Your Prints (isolated from existing shop/cart flows)
Route::get('/design-your-prints', function () {
    $page_content = [
        'meta_title' => 'Design Your Prints - Shadows Photo Printing',
        'meta_description' => 'Automatic print dimension, aspect ratio, and image quality detection for photo prints, enlargements, posters, and canvas.',
    ];
    $qualityConfig = config('print_quality');
    $dbCatalog = null;
    $shippingCountry = \Illuminate\Support\Facades\Session::get('shop_shipping_country', 'AU');
    if (!in_array($shippingCountry, ['AU', 'NZ'], true)) {
        $shippingCountry = 'AU';
    }
    $shippingCountries = collect([
        (object) ['code' => 'AU', 'name' => 'Australia'],
        (object) ['code' => 'NZ', 'name' => 'New Zealand'],
    ]);
    $cartItemCount = 0;
    $cartTotalPrice = 0.0;

    try {
        $cartService = app(\App\Services\CartService::class);
        $categories = \App\Models\ProductCategory::whereNotIn('slug', ['photos-for-sale', 'gift-card', 'hand-craft'])
            ->get(['id', 'name', 'slug']);

        if ($shippingCountry === 'NZ' && config('nz_catalog.allowed_category_ids')) {
            $categories = $categories->whereIn('id', config('nz_catalog.allowed_category_ids'))->values();
        }

        $allProducts = \App\Models\Product::where('category_id', '!=', 20)
            ->orderBy('position', 'asc')
            ->get(['id', 'category_id', 'product_title', 'product_price', 'position']);

        $parseDimensions = function (string $title): array {
            $t = strtolower(trim($title));
            if (preg_match('/\ba0\b/i', $t)) return [46.81, 33.11];
            if (preg_match('/\ba1\b/i', $t)) return [33.11, 23.39];
            if (preg_match('/\ba2\b/i', $t)) return [23.39, 16.54];
            if (preg_match('/\ba3\b/i', $t)) return [16.54, 11.69];
            if (preg_match('/\ba4\b/i', $t)) return [11.69, 8.27];
            if (preg_match('/(\d+(?:\.\d+)?)\s*(cm)?\s*[x×]\s*(\d+(?:\.\d+)?)\s*(cm)?/i', $t, $m)) {
                $a = (float) $m[1];
                $b = (float) $m[3];
                $isCm = !empty($m[2]) || !empty($m[4]);
                if ($isCm) {
                    $a = round($a / 2.54, 2);
                    $b = round($b / 2.54, 2);
                }
                return [max($a, $b), min($a, $b)];
            }
            return [6.0, 4.0];
        };

        $catList = [];
        foreach ($categories as $cat) {
            $isPackageCat = ($cat->slug === 'wedding-package');
            $isCanvas = str_contains(strtolower($cat->slug), 'canvas');
            $catProducts = $allProducts->where('category_id', $cat->id);
            if ($catProducts->isEmpty() && !$isPackageCat) continue;

            $sizes = [];
            foreach ($catProducts as $p) {
                [$wIn, $hIn] = $parseDimensions($p->product_title);
                $salePrice = $cartService->getProductSalePrice($p->id);
                $unitPrice = !empty($salePrice) ? (float) $salePrice : (float) $p->product_price;
                $hasBorder = str_contains(strtolower($p->product_title), '4mm') || str_contains(strtolower($p->product_title), 'white border');

                $sizes[] = [
                    'id' => 'prod_' . $p->id,
                    'productId' => $p->id,
                    'categoryId' => $cat->slug,
                    'label' => preg_replace('/\s+/', ' ', trim($p->product_title)),
                    'widthIn' => $wIn,
                    'heightIn' => $hIn,
                    'unitPrice' => $unitPrice,
                    'hasBorder' => $hasBorder,
                    'position' => (int) ($p->position ?? 0),
                ];
            }

            $catList[] = [
                'id' => $cat->slug,
                'dbId' => $cat->id,
                'name' => ucfirst($cat->name),
                'supportsBorder' => !$isCanvas,
                'isCanvas' => $isCanvas,
                'isPackageCategory' => $isPackageCat,
                'sizes' => $sizes,
            ];
        }

        if (!empty($catList)) {
            $dbCatalog = ['categories' => $catList];
        }

        $countriesDb = \App\Models\Country::whereIn('code', ['AU', 'NZ'])
            ->orderByRaw("FIELD(code, 'AU', 'NZ')")
            ->get(['name', 'code']);
        if ($countriesDb->isNotEmpty()) {
            $shippingCountries = $countriesDb;
        }
    } catch (\Throwable $e) {
        $dbCatalog = null;
    }

    $sessionImages = [];
    foreach (\Illuminate\Support\Facades\Session::get('temImages', []) as $url) {
        if (!is_string($url) || trim($url) === '') continue;
        $path = parse_url($url, PHP_URL_PATH) ?: $url;
        $base = basename($path);
        $cleanName = preg_replace('/^\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2}-\d+-(?:[^-]+-)?/', '', $base) ?: $base;
        $localPath = public_path(ltrim($path, '/'));
        $sizeBytes = is_file($localPath) ? (int) @filesize($localPath) : 0;
        $sessionImages[] = [
            'url' => $url,
            'filename' => $cleanName,
            'sizeBytes' => $sizeBytes,
        ];
    }

    if (empty($sessionImages)) {
        return redirect('/shop');
    }

    $currentCartItems = [];
    try {
        $activeCart = \Illuminate\Support\Facades\Auth::check()
            ? \App\Models\Cart::where('user_id', \Illuminate\Support\Facades\Auth::id())->with('items.product')->first()
            : \App\Models\Cart::where('session_id', \Illuminate\Support\Facades\Session::getId())->with('items.product')->first();
        if ($activeCart) {
            foreach ($activeCart->items as $ci) {
                $currentCartItems[] = [
                    'product_id' => $ci->product_id,
                    'quantity' => (int) $ci->quantity,
                    'is_package' => (int) ($ci->is_package ?? 0),
                    'package_product_id' => $ci->package_product_id,
                    'category_id' => $ci->product ? $ci->product->category_id : null,
                ];
            }
        }
    } catch (\Throwable $e) {
        $currentCartItems = [];
    }

    return view('front-end.design-your-prints', compact(
        'page_content',
        'qualityConfig',
        'dbCatalog',
        'shippingCountry',
        'shippingCountries',
        'cartItemCount',
        'cartTotalPrice',
        'sessionImages',
        'currentCartItems'
    ));
})->name('design-your-prints');

Route::post('/design-your-prints/upload-temp', function (\Illuminate\Http\Request $request) {
    $uploadedFiles = $request->file('files', []);
    if (empty($uploadedFiles)) {
        return response()->json(['error' => true, 'message' => 'No images received.'], 422);
    }

    $temImagesStore = \Illuminate\Support\Facades\Session::get('temImages', []);
    $saved = [];

    foreach ($uploadedFiles as $file) {
        if (!$file || !$file->isValid()) continue;
        $origClientName = $file->getClientOriginalName();
        $url = \App\Services\S3UploadService::uploadUploadedFile($file, 'dyp-upload');

        $temImagesStore[] = $url;
        $saved[] = [
            'url' => $url,
            'filename' => $origClientName,
        ];
    }

    \Illuminate\Support\Facades\Session::put('temImages', $temImagesStore);

    return response()->json([
        'error' => false,
        'images' => $saved,
    ]);
})->name('design-your-prints.upload-temp');

Route::post('/design-your-prints/remove-temp', function (\Illuminate\Http\Request $request) {
    $targetUrl = (string) $request->input('url', '');
    $temImagesStore = \Illuminate\Support\Facades\Session::get('temImages', []);
    $filtered = array_values(array_filter($temImagesStore, fn ($u) => $u !== $targetUrl));
    \Illuminate\Support\Facades\Session::put('temImages', $filtered);

    return response()->json(['error' => false, 'count' => count($filtered)]);
})->name('design-your-prints.remove-temp');

Route::post('/design-your-prints/validate-order', function (\Illuminate\Http\Request $request, \App\Services\PrintQualityService $qualityService) {
    $items = $request->input('items', []);
    if (!is_array($items) || empty($items)) {
        return response()->json(['error' => true, 'message' => 'No print items provided.'], 422);
    }

    $validated = [];
    foreach ($items as $item) {
        $srcW = (int) ($item['sourceWidthPx'] ?? 0);
        $srcH = (int) ($item['sourceHeightPx'] ?? 0);
        $prtW = (float) ($item['finishedWidthIn'] ?? 0);
        $prtH = (float) ($item['finishedHeightIn'] ?? 0);
        $borderMm = (float) ($item['borderMm'] ?? 0);
        $qty = max(1, (int) ($item['quantity'] ?? 1));

        $calc = $qualityService->calculate($srcW, $srcH, $prtW, $prtH, $borderMm);
        $validated[] = array_merge($item, [
            'quantity' => $qty,
            'server_verified' => true,
            'server_metrics' => $calc,
        ]);
    }

    return response()->json([
        'error' => false,
        'validated_items' => $validated,
        'message' => count($validated) . ' print line(s) validated on server and ready for cart.',
    ]);
})->name('design-your-prints.validate-order');

Route::post('/design-your-prints/add-to-cart', function (\Illuminate\Http\Request $request) {
    $linesRaw = $request->input('lines');
    $lines = is_string($linesRaw) ? json_decode($linesRaw, true) : $linesRaw;

    if (!is_array($lines) || empty($lines)) {
        return response()->json(['error' => true, 'message' => 'Please select at least 1 product quantity to add to cart.'], 422);
    }

    $savedUrls = [];
    $uploadedFiles = $request->file('files', []);

    foreach ($uploadedFiles as $fileKey => $file) {
        if (!$file || !$file->isValid()) continue;
        $savedUrls[$fileKey] = \App\Services\S3UploadService::uploadUploadedFile($file, 'dyp-cropped');
    }

    // Group cart_items by uploaded image (preferring already-saved temp image URL)
    $grouped = [];
    foreach ($lines as $line) {
        $fileKey = (string) ($line['fileKey'] ?? '');
        $productId = (int) ($line['productId'] ?? 0);
        $qty = (int) ($line['quantity'] ?? 0);
        $imageUrl = (string) ($line['imageUrl'] ?? ($savedUrls[$fileKey] ?? ''));
        if ($productId <= 0 || $qty <= 0 || $imageUrl === '') {
            continue;
        }
        $grouped[$imageUrl][] = [
            'product_id' => $productId,
            'quantity' => $qty,
            'is_package' => !empty($line['isPackage']) ? 1 : 0,
            'package_product_id' => $line['packageProductId'] ?? null,
            'package_price' => $line['packagePrice'] ?? null,
            'category_id' => $line['dbCategoryId'] ?? null,
            'dyp_meta' => [
                'fit_mode' => (string) ($line['fitMode'] ?? 'fit'),
                'is_cropped' => !empty($line['isCropped']),
                'fill_offset_x' => (float) ($line['fillOffsetX'] ?? 0),
                'fill_offset_y' => (float) ($line['fillOffsetY'] ?? 0),
                'fill_zoom' => (float) ($line['fillZoom'] ?? 1),
                'crop_rect' => $line['cropRect'] ?? null,
                'printable_width_in' => isset($line['printableWidthIn']) ? (float) $line['printableWidthIn'] : null,
                'printable_height_in' => isset($line['printableHeightIn']) ? (float) $line['printableHeightIn'] : null,
                'border_mm' => (float) ($line['borderMm'] ?? 0),
            ],
        ];
    }

    if (empty($grouped)) {
        return response()->json(['error' => true, 'message' => 'No valid product IDs or quantities were provided.'], 422);
    }

    $cartController = app(\App\Http\Controllers\CartController::class);
    $lastResponse = null;
    $allEcommerceItems = [];
    $allEcommerceValue = 0.0;

    foreach ($grouped as $imageUrl => $cartItems) {
        $subRequest = \Illuminate\Http\Request::create('/add-to-cart', 'POST', [
            'selectedImages' => [$imageUrl],
            'cart_items' => $cartItems,
            'item_type' => 'shop',
        ]);
        $subRequest->setLaravelSession($request->session());
        $subRequest->setUserResolver($request->getUserResolver());

        $res = $cartController->addToCart($subRequest);
        $data = method_exists($res, 'getData') ? $res->getData(true) : [];
        if (!empty($data['error'])) {
            return response()->json($data, 200);
        }
        if (!empty($data['ecommerce']['items'])) {
            foreach ($data['ecommerce']['items'] as $ecItem) {
                $allEcommerceItems[] = $ecItem;
            }
            $allEcommerceValue += (float) ($data['ecommerce']['value'] ?? 0);
        }

        // Persist fit/fill mode & crop positioning on matching CartData items
        $cart = \Illuminate\Support\Facades\Auth::check()
            ? \App\Models\Cart::where('user_id', \Illuminate\Support\Facades\Auth::id())->first()
            : \App\Models\Cart::where('session_id', \Illuminate\Support\Facades\Session::getId())->first();
        if ($cart) {
            foreach ($cartItems as $ci) {
                \App\Models\CartData::where('cart_id', $cart->id)
                    ->where('product_id', $ci['product_id'])
                    ->where('selected_images', $imageUrl)
                    ->update(['product_desc' => json_encode($ci['dyp_meta'])]);
            }
        }

        $lastResponse = $data;
    }

    return response()->json([
        'error' => false,
        'count' => $lastResponse['count'] ?? 0,
        'ecommerce' => [
            'currency' => 'AUD',
            'value' => round($allEcommerceValue, 2),
            'items' => $allEcommerceItems,
        ],
        'redirect' => route('cart'),
        'message' => 'Items added to cart successfully!',
    ]);
})->name('design-your-prints.add-to-cart');

Route::get('/{slug?}',[BasePagesController::class,'pages']);
Route::get('{route?}/{slug?}',[BasePagesController::class,'pages']);


