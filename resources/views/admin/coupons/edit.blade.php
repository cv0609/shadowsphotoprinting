@extends('admin.layout.main')
@section('page-content')

<div class="right_col" role="main" style="min-height: 3963px;">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ route('coupons-list') }}">Coupons</a></li>
          <li class="breadcrumb-item"><a href="#">Edit Coupon</a></li>
        </ol>
    </nav>
<div class="">
<div class="row">
    <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
            <div class="x_title">
                <h2>Edit Coupon</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <br>
                <form action="{{ route('coupon-update') }}" method="POST" id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left" enctype="multipart/form-data" novalidate="">
                    @csrf
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="coupon_type" >Coupon Type <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6">

                           <select class="form-control" name="coupon_type" >
                               <option value="">Select</option>
                                <option value="0" <?= ($coupon_detail->type == "0" ? "selected" : "") ?> >Amount</option>
                                <option value="1" <?= ($coupon_detail->type == "1" ? "selected" : "") ?>>Percent</option>
                        </select>
                        @error('coupon_type')
                        <span class="text-danger">{{ $message }}</span>
                       @enderror
                    </div>

                    </div>
                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="code">Code <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="text" id="code" name="code" required="required" class="form-control" value="{{ $coupon_detail->code }}">
                            @error('code')
                            <span class="text-danger">{{ $message }}</span>
                           @enderror
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="amount">Amount <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="number" id="amount" name="amount" required="required" class="form-control" step=".01" value="{{ $coupon_detail->amount }}">
                            @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                            @if(Session::has('percent_error'))
                             <span class="text-danger">{{ Session::get('percent_error') }}</span>
                            @endif

                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="minimum_spend"> Minimum Spend <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="number" id="minimum_spend" name="minimum_spend" required="required" class="form-control" step=".01" value="{{ $coupon_detail->minimum_spend }}">
                            @error('minimum_spend')
                            <span class="text-danger">{{ $message }}</span>
                           @enderror
                           @if(Session::has('minimum_amount'))
                           <span class="text-danger">{{ Session::get('minimum_amount') }}</span>
                           @endif
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="maximum_spend"> Maximum Spend <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="number" id="maximum_spend" name="maximum_spend" required="required" class="form-control" step=".01"  value="{{ $coupon_detail->maximum_spend }}">
                            @error('maximum_spend')
                            <span class="text-danger">{{ $message }}</span>
                           @enderror
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="start_date">Start Date<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="date" id="start_date" name="start_date" required="required" class="form-control inputDate" step=".01" value="{{ $coupon_detail->start_date }}">
                            @error('start_date')
                            <span class="text-danger">{{ $message }}</span>
                           @enderror
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="end_date">End Date<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                            <input type="date" id="end_date" name="end_date" required="required" class="form-control inputDate" step=".01" value="{{ $coupon_detail->end_date }}">
                            @error('end_date')
                            <span class="text-danger">{{ $message }}</span>
                           @enderror
                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="products" >Only Products<span ></span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <select class="form-control" id="optlist" name="products[]" multiple="multiple">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"<?= (in_array($product->id,explode(',',$coupon_detail->products))) ? "selected" : ""  ?>>{{ $product->product_title }}</option>
                                @endforeach

                            </select>
                            @error('products')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="item form-group ">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="products" >Only Category<span ></span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <select class="form-control " id="optcatelist" name="product_category[]" multiple="multiple">
                                @foreach ($ProductCategory as $category)
                                    <option value="{{ $category->id }}" <?= (in_array($category->id,explode(',',$coupon_detail->product_category))) ? "selected" : ""  ?>>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('products')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @php
                        $selectedGiftCards = !empty($coupon_detail->gift_card_ids) ? explode(',', $coupon_detail->gift_card_ids) : [];
                        $savedCatIds = !empty($coupon_detail->product_category) ? explode(',', $coupon_detail->product_category) : [];
                        $giftCardCatId = (string)($giftCardCategory->id ?? '6');
                        $showGiftCards = in_array($giftCardCatId, $savedCatIds) || !empty($coupon_detail->gift_card_ids);
                    @endphp

                    <div class="item form-group {{ $showGiftCards ? '' : 'd-none' }}" id="gift_cards_group">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="gift_cards_select">Applicable Gift Cards</label>
                        <div class="col-md-6 col-sm-6">
                            <select class="form-control" id="gift_cards_select" name="gift_cards[]" multiple="multiple">
                                <option value="all" {{ in_array('all', $selectedGiftCards) ? 'selected' : '' }}>All Gift Cards</option>
                                @if(isset($giftCards))
                                    @foreach ($giftCards as $giftCard)
                                        <option value="{{ $giftCard->id }}" {{ in_array((string)$giftCard->id, $selectedGiftCards) ? 'selected' : '' }}>{{ $giftCard->product_title }}</option>
                                    @endforeach
                                @endif
                            </select>
                            <small class="form-text text-muted">Select "All Gift Cards" or specific gift card(s) this coupon applies to.</small>
                        </div>
                    </div>

                    <div class="item form-group ">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="products" >Usage Limit<span ></span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="number" class="form-control inputDate" name="use_limit" placeholder="Usage Limit" value="{{ $coupon_detail->use_limit }}">
                            @error('products')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="item form-group ">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="products" >Bulk Quantity<span ></span>
                        </label>
                        <div class="col-md-6 col-sm-6">
                            <input type="number" class="form-control inputDate" name="bulk_qty" placeholder="Quantity" value="{{ $coupon_detail->qty }}">
                            @error('bulk_qty')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="item form-group control-label">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="auto_applied">Automatic coupon applied<span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                           <div class="checkbox">
                            <label>
                                <input type="checkbox" value="1" name="auto_applied" {{ $coupon_detail->auto_applied ? 'checked' : '' }}> Automatic coupon applied
                            </label>

                           </div>
                        </div>
                    </div>

                    <div class="item form-group control-label">
                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="is_gift_card">Gift Card Voucher<span class="required"></span>
                        </label>
                        <div class="col-md-6 col-sm-6 ">
                           <div class="checkbox">
                            <label>
                                <input type="checkbox" value="1" name="is_gift_card" {{ ($coupon_detail->is_gift_card ?? '0') == '1' ? 'checked' : '' }}> Mark as Gift Card Voucher
                            </label>
                           </div>
                        </div>
                    </div>

                    <div class="ln_solid"></div>
                    <div class="card mb-4 border" style="max-width: 100%; overflow: hidden; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="card-header d-flex align-items-center justify-content-between py-3 px-4 cursor-pointer coupon-rule-toggle" role="button" data-toggle="collapse" data-target="#coupon-rule-collapse" aria-expanded="{{ ($coupon_detail->rule_enabled ?? false) ? 'true' : 'false' }}" aria-controls="coupon-rule-collapse" style="cursor: pointer; background: linear-gradient(180deg, #f8f9fa 0%, #eef1f4 100%); border-bottom: 1px solid #dee2e6;">
                            <div class="d-flex align-items-center">
                                <span class="mr-2" style="font-size: 1.25rem; line-height: 1;">&#9679;</span>
                                <h5 class="mb-0 font-weight-bold" style="color: #2c3e50;">1st at full price, 2nd onward at discount</h5>
                            </div>
                            <span class="coupon-rule-chevron" style="transition: transform 0.25s ease; color: #6c757d;">&#9660;</span>
                        </div>
                        <div class="collapse {{ ($coupon_detail->rule_enabled ?? false) ? 'show' : '' }}" id="coupon-rule-collapse">
                            <div class="card-body py-4 px-4" style="background: #fff;">
                                <p class="text-muted small mb-3">Uses the category from <strong>Only Category</strong> above and the same discount type (Amount or Percent) as the main coupon. First item in that category stays full price; extra items get the discount value below.</p>
                                <div class="form-group mb-0">
                                    <div class="checkbox">
                                        <label style="display: block; margin: 0;">
                                            <input type="checkbox" value="1" name="rule_enabled" id="rule_enabled" {{ ($coupon_detail->rule_enabled ?? false) ? 'checked' : '' }}> Enable: first item in category at full price, 2nd item onward get the discount above (Coupon Type & Amount)
                                            <input type="hidden" name="rule_leave_first" value="1">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="coupon_id" value="{{ $coupon_detail->id }}">

                    <div class="ln_solid"></div>
                        <div class="item form-group">
                            <div class="col-md-6 col-sm-6 offset-md-3">
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@endsection

@section('custom-script')
<script>
    $(function(){
        var dtToday = new Date();

        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
            day = '0' + day.toString();

        var maxDate = year + '-' + month + '-' + day;

        $('.inputDate').attr('min', maxDate);
    });

    $(document).ready(function() {
        $('#optlist').select2({
            placeholder: 'Select products',
            allowClear: true
        });
    });

    $(document).ready(function() {
        $('#optcatelist').select2({
            placeholder: 'Select product category',
            allowClear: true
        });

        $('#gift_cards_select').select2({
            placeholder: 'Select gift cards',
            allowClear: true
        });

        var giftCardCatId = '{{ $giftCardCategory->id ?? 6 }}';

        function checkGiftCardCategory() {
            var selectedCats = $('#optcatelist').val() || [];
            if (selectedCats.indexOf(giftCardCatId) !== -1 || selectedCats.indexOf(parseInt(giftCardCatId)) !== -1) {
                $('#gift_cards_group').removeClass('d-none');
            } else {
                $('#gift_cards_group').addClass('d-none');
            }
        }

        $('#optcatelist').on('change', checkGiftCardCategory);
    });

    $(document).ready(function() {
        var $collapse = $('#coupon-rule-collapse');
        var $chevron = $('.coupon-rule-chevron');
        function setChevron() {
            $chevron.css('transform', $collapse.hasClass('show') ? 'rotate(180deg)' : 'rotate(0deg)');
        }
        setChevron();
        $collapse.on('show.bs.collapse', function() { $chevron.css('transform', 'rotate(180deg)'); });
        $collapse.on('hide.bs.collapse', function() { $chevron.css('transform', 'rotate(0deg)'); });
    });

</script>
@endsection
