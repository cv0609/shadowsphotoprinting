@extends('front-end.layout.main')
@section('styles')
<style>
                html,
                body,
                .main-page {
                    background-color: #FFFFFF !important;
                }

                section.instructions {
                    background-color: #FFFFFF !important;
                    padding: 40px 0 36px !important;
                }

                section.instructions > .container,
                section.kad_product_wrapper > .container {
                    width: 100% !important;
                    max-width: 1600px !important;
                    margin: 0 auto !important;
                    padding: 0 clamp(24px, 5vw, 96px) !important;
                }

                .shop-v3-header {
                    margin-bottom: 28px;
                    padding-bottom: 18px;
                    border-bottom: 1px solid #ECEAE4;
                }

                .shop-v3-eyebrow {
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    font-size: 12px;
                    font-weight: 600;
                    letter-spacing: 1.8px;
                    text-transform: uppercase;
                    color: #87374D;
                    margin-bottom: 8px;
                }

                .shop-v3-title {
                    font-family: 'Marcellus', Georgia, serif;
                    font-size: clamp(32px, 3.2vw, 44px);
                    font-weight: 400;
                    line-height: 1.1;
                    color: #292725;
                    margin: 0;
                }

                .shop-back-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    color: #506B5B;
                    background: #FFFFFF;
                    border: 1px solid #506B5B;
                    padding: 9px 18px;
                    border-radius: 6px;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    font-size: 14px;
                    font-weight: 600;
                    line-height: 1.2;
                    text-decoration: none;
                    cursor: pointer;
                    transition: background-color 0.2s ease, color 0.2s ease;
                }

                .shop-back-link .shop-back-arrow {
                    font-size: 16px;
                    line-height: 1;
                    display: inline-block;
                    transform: translateY(-1px);
                }

                .shop-back-link:hover {
                    background: #506B5B;
                    color: #FFFFFF;
                    text-decoration: none;
                }

                .shop-order-options-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 28px;
                    align-items: stretch;
                    margin-bottom: 36px;
                }

                .shop-order-options-grid.single-option-mode {
                    grid-template-columns: 1fr;
                }

                .shop-order-options-grid .fcsg-wrap,
                .shop-order-options-grid .shop-design-prints-card {
                    width: 100%;
                    margin: 0;
                    display: flex;
                }

                .shop-order-options-grid .fcsg-form,
                .shop-order-options-grid .uploading {
                    width: 100%;
                    height: 100%;
                    display: flex;
                }

                .shop-order-options-grid .uploading-img {
                    max-width: none;
                    width: 100%;
                    height: 100%;
                    margin-bottom: 0;
                    padding: 32px 26px;
                    background-color: #FAF7F0 !important;
                    border: 1px solid #EDE8DC !important;
                    border-radius: 14px !important;
                    text-align: center;
                    display: flex;
                    flex-direction: column;
                    justify-content: flex-start;
                    align-items: center;
                    transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
                }

                .shop-order-options-grid .uploading-img:hover {
                    background-color: #E3EAE4 !important;
                    border-color: #C9D6CC !important;
                    box-shadow: 0 12px 26px rgba(48, 54, 50, 0.08);
                }

                .shop-order-options-grid .order-option-title {
                    margin: 0 0 10px;
                    font-family: 'Marcellus', Georgia, serif;
                    font-size: 28px;
                    font-weight: 400;
                    line-height: 1.2;
                    color: #292725 !important;
                }

                .shop-order-options-grid .order-option-subtitle {
                    margin: 0 0 12px;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    color: #363B35 !important;
                    font-size: 16.5px;
                    line-height: 1.55;
                }

                .shop-order-options-grid .order-option-legacy-note {
                    margin: 0 0 10px;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    color: #55605A !important;
                    font-size: 14.5px;
                    line-height: 20px;
                }

                .shop-order-options-grid #selectedFiles,
                .shop-order-options-grid #selectedFiles *,
                .shop-order-options-grid #dypSelectedFiles,
                .shop-order-options-grid #dypSelectedFiles * {
                    color: #354D40 !important;
                    font-weight: 600;
                }

                .shop-order-options-grid #selectedFiles,
                .shop-order-options-grid #dypSelectedFiles {
                    width: 100%;
                    max-height: 160px;
                    overflow-y: auto;
                    margin-bottom: 10px;
                    padding-right: 4px;
                }

                .shop-order-options-grid .fupload-processing,
                .shop-order-options-grid .dyp-fupload-processing {
                    color: #506B5B !important;
                    font-weight: 600;
                    font-size: 14px;
                }

                .shop-order-options-grid .order-option-steps-hint {
                    margin: 4px 0 12px;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    color: #87374D !important;
                    font-size: 13.5px;
                    font-weight: 600;
                    line-height: 18px;
                }

                .shop-order-options-grid .order-option-actions {
                    margin-top: auto;
                    padding-top: 10px;
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 10px;
                }

                .shop-order-options-grid a.button,
                .shop-order-options-grid a.dyp-card-btn {
                    background-color: #506B5B !important;
                    border: 1px solid #506B5B !important;
                    border-radius: 6px !important;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    color: #FFFFFF !important;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    font-size: 14px;
                    font-weight: 600;
                    padding: 11px 24px;
                    line-height: 1.4;
                    text-decoration: none;
                    text-shadow: none;
                    transition: background-color 0.2s ease, border-color 0.2s ease;
                }

                .shop-order-options-grid a.button:hover,
                .shop-order-options-grid a.dyp-card-btn:hover {
                    background-color: #354D40 !important;
                    border-color: #354D40 !important;
                    color: #FFFFFF !important;
                }

                .shop-instructions-widget {
                    background-color: #FAF7F0;
                    border: 1px solid #EDE8DC;
                    border-left: 4px solid #506B5B;
                    border-radius: 12px;
                    padding: 28px 32px;
                }

                .shop-instructions-widget h3 {
                    font-family: 'Marcellus', Georgia, serif !important;
                    font-size: 26px !important;
                    font-weight: 400 !important;
                    line-height: 1.25 !important;
                    color: #292725 !important;
                    margin: 0 0 16px !important;
                }

                .shop-instructions-widget .tinymce,
                .shop-instructions-widget .tinymce li,
                .shop-instructions-widget .tinymce p {
                    font-family: 'Figtree', 'DM Sans', sans-serif !important;
                    font-size: 16.5px !important;
                    line-height: 1.65 !important;
                    color: #363B35 !important;
                }

                .shop-instructions-widget .tinymce ol {
                    padding-left: 20px;
                    margin-bottom: 0;
                }

                .shop-instructions-widget .tinymce li + li {
                    margin-top: 8px;
                }

                section.kad_product_wrapper {
                    background-color: #FFFFFF !important;
                    padding: 20px 0 64px !important;
                }

                .kad_product_wrapper .product-category {
                    background-color: #FAF7F0 !important;
                    border: 1px solid #EDE8DC !important;
                    border-radius: 14px !important;
                    overflow: hidden;
                    transition: background-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
                }

                .kad_product_wrapper .product-category:hover {
                    background-color: #E3EAE4 !important;
                    border-color: #C9D6CC !important;
                    transform: translateY(-3px);
                    box-shadow: 0 12px 26px rgba(48, 54, 50, 0.08);
                }

                .kad_product_wrapper .product-category .cat-intrinsic {
                    background: #FFFFFF;
                }

                .kad_product_wrapper .product-cat-title {
                    padding: 16px 18px !important;
                    background: transparent !important;
                }

                .kad_product_wrapper .product-cat-title h3 {
                    font-family: 'Marcellus', Georgia, serif !important;
                    font-size: 21px !important;
                    font-weight: 400 !important;
                    color: #292725 !important;
                    margin: 0 !important;
                }

                .kad_product_wrapper .product-cat-title h3 .count {
                    color: #87374D !important;
                    font-family: 'Figtree', 'DM Sans', sans-serif;
                    font-size: 14px;
                    font-weight: 600;
                }

                @media (max-width: 767px) {
                    section.instructions > .container,
                    section.kad_product_wrapper > .container {
                        padding: 0 18px !important;
                    }

                    section.instructions {
                        padding: 28px 0 24px !important;
                    }

                    .shop-order-options-grid {
                        grid-template-columns: 1fr;
                        gap: 16px;
                    }

                    .shop-order-options-grid .uploading-img {
                        padding: 24px 18px;
                    }

                    .shop-instructions-widget {
                        padding: 22px 20px;
                    }
                }
            </style>
@endsection
@section('content')
@php
$PageDataService = app(App\Services\PageDataService::class);
$productCount = $PageDataService->getShopProductsBySlug();

// Get X-Amz-Signature
$s3_access_key = env("S3_ACCESS_KEY");
$s3_secret_key = env("S3_SECRET_KEY");
$s3_bucketname = env("S3_BUCKET");
$s3_region = env("S3_REGION");

$amazon_url = 'https://'.$s3_bucketname.'.s3-'.$s3_region.'.amazonaws.com/';

$short_date = gmdate('Ymd');
$iso_date = gmdate("Ymd\THis\Z");
$expiration_date = gmdate('Y-m-d\TG:i:s\Z', strtotime('+1 hours'));

$policy = utf8_encode(
json_encode(
array(
'expiration' => $expiration_date,
'conditions' => array(
array('acl' => "private"),
array('bucket' => $s3_bucketname),
array('starts-with', '$key', ''),
array('starts-with', '$name', ''),
array('starts-with', '$Content-Type', ''),
array('content-length-range', '1', 5000000000),
array('x-amz-credential' => $s3_access_key.'/'.$short_date.'/'.$s3_region.'/s3/aws4_request'),
array('x-amz-algorithm' => 'AWS4-HMAC-SHA256'),
array('X-amz-date' => $iso_date)
)
)
)
);
$kdate = hash_hmac('sha256', $short_date, 'AWS4' . $s3_secret_key, true);
$kregion = hash_hmac('sha256', $s3_region, $kdate, true);
$kservice = hash_hmac('sha256', "s3", $kregion, true);
$ksigning = hash_hmac('sha256', "aws4_request", $kservice, true);
$signature = hash_hmac('sha256', base64_encode($policy), $ksigning);
@endphp

<!-- HERO SECTION -->

<section class="instructions">
    <div class="container">
        <div class="shop-v3-header">
            <div class="shop-v3-eyebrow">PRINT ORDERING</div>
            <h1 class="shop-v3-title">Shop Photo Prints</h1>
        </div>
        <div class="instructions-inner">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div id="shopOrderOptionsBack" style="display: none; margin-bottom: 16px;">
                <a href="javascript:;" id="btnChooseDifferentOption" class="shop-back-link">
                    <span class="shop-back-arrow" aria-hidden="true">&#8592;</span>
                    <span>Choose a different option</span>
                </a>
            </div>

            <div class="shop-order-options-grid" id="shopOrderOptionsGrid">
                <div class="fcsg-wrap" id="selectImagesCard">
                    <form id="uploadForm" class="fcsg-form" action="{{ route('shop-detail') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="uploading">
                            <div class="uploading-img" id="img-upload-container">
                                <h3 class="order-option-title">Select Images</h3>
                                <p class="order-option-subtitle">Have print-ready files? Upload multiple photos in bulk.</p>
                                <p class="order-option-legacy-note">{{ $page_content['select_images_for_upload_title'] }}</p>
                                <div id="selectedFiles"></div>
                                <p class="order-option-steps-hint">Step 1: Select images &rarr; Step 2: Upload images</p>
                                <div class="order-option-actions">
                                    <a id="selectfiles" href="javascript:;" class="button" style="position: relative; z-index: 1;">Select images</a>
                                    <a id="uploadfiles" href="javascript:;" class="button" style="display: none;">Upload images</a>
                                </div>
                                <div class="fupload-processing mt-2" style="display: none;">Processing images...</div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="shop-design-prints-card" id="designPrintsCard">
                    <div class="uploading">
                        <div class="uploading-img" id="dyp-img-upload-container">
                            <h3 class="order-option-title">Design Your Prints</h3>
                            <p class="order-option-subtitle">Need help sizing your images? Preview and adjust them before you order.</p>
                            <p class="order-option-legacy-note">Please select images for uploading:</p>
                            <div id="dypSelectedFiles"></div>
                            <p class="order-option-steps-hint">Step 1: Select images &rarr; Step 2: Upload images</p>
                            <div class="order-option-actions">
                                <a id="dypSelectFilesBtn" href="javascript:;" class="button dyp-card-btn">Select images</a>
                                <a id="dypUploadFilesBtn" href="javascript:;" class="button dyp-card-btn" style="display: none;">Upload images</a>
                            </div>
                            <div class="fupload-loading" style="visibility: hidden;">
                                <div class="dyp-fupload-processing" style="display: none;">Processing images...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="so-widget shop-instructions-widget">
                <h3>{{ $page_content['page_instruction_title'] }}</h3>
                <div class="tinymce ">
                    <ol>
                        {!! $page_content['page_instruction_description'] !!}
                    </ol>
                </div>
            </div>

            

            <script>
                (function() {
                    var STORAGE_KEY = 'shadowsShopOrderMode';
                    var grid = document.getElementById('shopOrderOptionsGrid');
                    var selectCard = document.getElementById('selectImagesCard');
                    var designCard = document.getElementById('designPrintsCard');
                    var selectedFiles = document.getElementById('selectedFiles');
                    var selectBtn = document.getElementById('selectfiles');
                    var uploadBtn = document.getElementById('uploadfiles');
                    var backWrap = document.getElementById('shopOrderOptionsBack');
                    var backBtn = document.getElementById('btnChooseDifferentOption');

                    // Design Your Prints upload elements (handled by Plupload S3 uploader below)
                    var dypSelectedFiles = document.getElementById('dypSelectedFiles');

                    if (!grid || !selectCard || !designCard || !selectedFiles || !backWrap || !backBtn) return;

                    function hasFiles() {
                        return selectedFiles.children.length > 0 || (dypSelectedFiles && dypSelectedFiles.children.length > 0);
                    }

                    function showMode(mode) {
                        if (mode === 'select') {
                            selectCard.style.display = '';
                            designCard.style.display = 'none';
                            grid.classList.add('single-option-mode');
                            backWrap.style.display = 'block';
                        } else if (mode === 'design') {
                            selectCard.style.display = 'none';
                            designCard.style.display = '';
                            grid.classList.add('single-option-mode');
                            backWrap.style.display = 'block';
                        } else {
                            selectCard.style.display = '';
                            designCard.style.display = '';
                            grid.classList.remove('single-option-mode');
                            backWrap.style.display = 'none';
                        }
                    }

                    function setMode(mode) {
                        try {
                            if (mode) sessionStorage.setItem(STORAGE_KEY, mode);
                            else sessionStorage.removeItem(STORAGE_KEY);
                        } catch (e) {}
                        showMode(mode);
                    }

                    // Restore persisted mode on page load / reload
                    var savedMode = null;
                    try {
                        savedMode = sessionStorage.getItem(STORAGE_KEY);
                    } catch (e) {}
                    if (selectedFiles.children.length > 0 || savedMode === 'select') {
                        setMode('select');
                    } else if (savedMode === 'design') {
                        setMode('design');
                    } else {
                        showMode(null);
                    }

                    if (selectBtn) {
                        selectBtn.addEventListener('click', function() {
                            setMode('select');
                        });
                    }

                    if (uploadBtn) {
                        uploadBtn.addEventListener('click', function() {
                            setMode('select');
                        });
                    }

                    // Keep focus mode active whenever files are present or added via Plupload
                    var observer = new MutationObserver(function() {
                        if (selectedFiles.children.length > 0) {
                            setMode('select');
                        }
                    });
                    observer.observe(selectedFiles, {
                        childList: true
                    });

                    if (dypSelectedFiles) {
                        var dypObserver = new MutationObserver(function() {
                            if (dypSelectedFiles.children.length > 0) {
                                setMode('design');
                            }
                        });
                        dypObserver.observe(dypSelectedFiles, {
                            childList: true
                        });
                    }

                    backBtn.addEventListener('click', function() {
                        var hadFiles = hasFiles();
                        if (hadFiles && !window.confirm('Your selected images will be cleared. Continue?')) {
                            return;
                        }
                        setMode(null);
                        if (hadFiles) {
                            window.location.reload();
                        }
                    });
                })();
            </script>

        </div>
    </div>
</section>


<section class="kad_product_wrapper">
    <div class="container">
        <div class="kad_product">

            <div class="row">


                {{-- <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="product-category">
                        <a href="javascript:void(0)">
                            <div class="cat-intrinsic">
                                <img src="assets/images/cart-page.jpg" alt="photos">
                            </div>
                            <div class="product-cat-title">
                                <h3>product-cat-title-area</h3>
                            </div>
                        </a>
                    </div>
                </div> --}}

                {{-- <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="product-category">
                        <a href="{{ url('our-products/bulkprints') }}">
                <div class="cat-intrinsic">
                    <img src="{{ asset('assets/images/bulk-print-img.jpg') }}" alt="Bulk Prints">
                </div>
                <div class="product-cat-title">
                    <h3>Bulkprints <small class="count">({{ $productCount['productCount'] }})</small></h3>
                </div>
                </a>
            </div>
        </div> --}}

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="product-category">
                <a href="{{ url('our-products/gift-card') }}">
                    <div class="cat-intrinsic">
                        <img src="{{ asset('assets/images/giftcard-shoppage.png') }}" alt="photo prints online australia">
                    </div>
                    <div class="product-cat-title">
                        <h3>Gift Card <small class="count">({{ $productCount['giftcardCount'] }})</small></h3>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="product-category">
                <a href="{{ url('our-products/hand-craft') }}">
                    <div class="cat-intrinsic">
                        <img src="{{ asset('assets/images/handcreaft-shop-page.png') }}" alt="Handcrafted Canvas Prints">
                    </div>
                    <div class="product-cat-title">
                        <h3>Hand Craft<small class="count">({{ $productCount['handCraftCount'] }})</small></h3>
                    </div>
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="product-category">
                <a href="{{ url('our-products/photos-for-sale') }}">
                    <div class="cat-intrinsic">
                        <img src="{{ asset('assets/images/photo-for-sale-shop.png') }}" alt="Professional Online Photo Prints">
                    </div>
                    <div class="product-cat-title">
                        <h3>Image <small class="count">({{ $productCount['photoSaleCount'] }})</small></h3>
                    </div>
                </a>
            </div>
        </div>
    </div>
    </div>
    </div>



</section>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/plupload.full.min.js') }}"></script>
<script src="{{ asset('assets/js/unicode.js') }}"></script>
<script src="{{ asset('assets/js/plupload.helper.js') }}"></script>
<script>
    // Keep CSRF Token Fresh
    setInterval(function() {
        $.ajax({
            method: "GET",
            url: "{{ route('shop-upload-image-csrf-refresh') }}",
            success: function() {
                resp = JSON.parse(result.response);
                document.querySelector('#uploadForm [name="_token"]').setAttribute('value', resp.csrf_token);
            }
        });
    }, 1800000);

    // PLUPLOAD
    var fupload_nmb = 1;
    var is_first_upload = 1;
    var fupload_allowed_nmb = 1000;
    var fuploaded = false;
    var fupload_files = [];
    var fuploaded_files = [];
    var fuploading = false;
    var fupload_folder = 'shadowsphotoprinting/raw/{{ strtolower(date("F")) . "-" . date("d-Y-Y-m-d-H-i-s") }}';
    var uploader = new plupload.Uploader({
        runtimes: 'html5,flash,silverlight,html4',
        file_data_name: 'file',
        browse_button: 'selectfiles', // you can pass an id...
        container: document.getElementById('img-upload-container'), // ... or DOM Element itself
        drop_element: document.getElementById('img-upload-container'), // ... or DOM Element itself
        // url : 'https://fotovenderau.s3-ap-southeast-2.amazonaws.com/',
        url: 'https://shadowsphotoprintinguploads.s3.ap-southeast-2.amazonaws.com/',
        flash_swf_url: '{{ asset("assets/js/Moxie.swf") }}',
        silverlight_xap_url: '{{ asset("assets/js/Moxie.xap") }}',
        dragdrop: true,
        max_retries: 3,

        filters: {
            max_file_size: '100mb',
            mime_types: [{
                title: "Image files",
                extensions: "jpg,jpeg,gif,png,webp"
            }]
        },

        multipart: true,
        multipart_params: {
            'acl': 'private',
            'X-Amz-Credential': '{{ $s3_access_key }}/{{ $short_date }}/{{ $s3_region }}/s3/aws4_request',
            'X-Amz-Algorithm': 'AWS4-HMAC-SHA256',
            'X-Amz-Date': '{{ $iso_date }}',
            'policy': '{{ base64_encode($policy) }}',
            'X-Amz-Signature': '{{ $signature }}'
        },

        init: {
            PostInit: function() {
                jQuery('#selectedFiles').html('').hide();
                jQuery('#uploadfiles').hide();
                jQuery('.fupload-process').hide();

                document.getElementById('uploadfiles').onclick = function() {
                    if (!fuploading) {
                        fuploading = true;
                        fupload_files = [];
                        jQuery('#selectfiles').hide();
                        jQuery('#uploadfiles').hide();
                        jQuery('.fupload-loading').css('visibility', 'visible');
                        uploader.start();
                    }
                    return false;
                };
            },

            FilesAdded: function(up, files) {
                jQuery('#selectedFiles').show();
                jQuery('.fupload-process').hide();
                jQuery('#uploadfiles').show();
                plupload.each(files, function(file) {
                    if (fupload_nmb <= fupload_allowed_nmb) {
                        document.getElementById('selectedFiles').innerHTML += '<p id="' + file.id + '">' + file.name + ' (' + plupload.formatSize(file.size) + ') <b></b> <i></i></p>';
                    }
                    fupload_nmb++;
                });
                if (fupload_nmb > fupload_allowed_nmb) {
                    up.splice(fupload_allowed_nmb);
                    jQuery('#selectfiles').addClass('disabled');
                }
            },

            UploadProgress: function(up, file) {
                document.getElementById(file.id).getElementsByTagName('b')[0].innerHTML = '<span>' + file.percent + "%</span>";
            },


            BeforeUpload: function(up, file) {
                // Add timestamp prefix to filename for uniqueness (including milliseconds)
                var now = new Date();
                var year = now.getFullYear();
                var month = ('0' + (now.getMonth() + 1)).slice(-2);
                var day = ('0' + now.getDate()).slice(-2);
                var hours = ('0' + now.getHours()).slice(-2);
                var minutes = ('0' + now.getMinutes()).slice(-2);
                var seconds = ('0' + now.getSeconds()).slice(-2);
                var milliseconds = ('000' + now.getMilliseconds()).slice(-3); // 3-digit milliseconds
                var unixTimestamp = Date.now(); // Full Unix timestamp in milliseconds
                var timestamp = year + '-' + month + '-' + day + '-' + hours + '-' + minutes + '-' + seconds + '-' + milliseconds + '-' + unixTimestamp;
                var sanitizedName = fupload_sanitize(file.name);
                file.name = timestamp + '-' + sanitizedName;
                fupload_files[fupload_files.length] = file;
                up.settings.multipart_params['key'] = fupload_folder + '/' + file.name;

                var regex = /(?:\.([^.]+))?$/;
                for (var i = 0; i < up.files.length; i++) {
                    if (file.id == up.files[i].id) {
                        var ext = regex.exec(up.files[i].name)[1];
                        up.settings.multipart_params['Content-Type'] = file.type;
                    }
                }
            },

            FileUploaded: function(uploader, file, result) {
                // var ufileurl = 'https://fotovenderau.s3-ap-southeast-2.amazonaws.com/'+fupload_folder+'/'+file.name;
                var ufileurl = 'https://shadowsphotoprintinguploads.s3.ap-southeast-2.amazonaws.com/' + fupload_folder + '/' + file.name;
                fuploaded_files[fuploaded_files.length] = ufileurl;
                is_first_upload = 0;
            },

            UploadComplete: function(files) {
                $('.fupload-processing').show();
                $.ajax({
                    method: "POST",
                    url: "{{ route('shop-upload-image') }}",
                    data: {
                        "images": fuploaded_files,
                        "_token": document.querySelector('#uploadForm [name="_token"]').getAttribute('value')
                    },
                    success: function(resp) {
                        setTimeout(() => {
                            $('.fupload-processing').hide();
                            document.querySelector('#uploadForm [name="_token"]').setAttribute('value', resp.csrf_token);

                            window.location.replace(document.getElementById('uploadForm').getAttribute('action'));
                        }, 12000);
                    }
                });
            },

            Error: function(up, err) {
                alert('Upload interrupted. Retrying...');
            }
        }
    });
    uploader.init();

    // Design Your Prints: Exact same Plupload S3 Uploader with per-file % progress bar
    var dyp_fupload_nmb = 1;
    var dyp_fuploaded_files = [];
    var dyp_fuploading = false;
    var dypUploader = new plupload.Uploader({
        runtimes: 'html5,flash,silverlight,html4',
        file_data_name: 'file',
        browse_button: 'dypSelectFilesBtn',
        container: document.getElementById('dyp-img-upload-container'),
        drop_element: document.getElementById('dyp-img-upload-container'),
        url: 'https://shadowsphotoprintinguploads.s3.ap-southeast-2.amazonaws.com/',
        flash_swf_url: '{{ asset("assets/js/Moxie.swf") }}',
        silverlight_xap_url: '{{ asset("assets/js/Moxie.xap") }}',
        dragdrop: true,
        max_retries: 3,

        filters: {
            max_file_size: '100mb',
            mime_types: [{
                title: "Image files",
                extensions: "jpg,jpeg,gif,png,webp"
            }]
        },

        multipart: true,
        multipart_params: {
            'acl': 'private',
            'X-Amz-Credential': '{{ $s3_access_key }}/{{ $short_date }}/{{ $s3_region }}/s3/aws4_request',
            'X-Amz-Algorithm': 'AWS4-HMAC-SHA256',
            'X-Amz-Date': '{{ $iso_date }}',
            'policy': '{{ base64_encode($policy) }}',
            'X-Amz-Signature': '{{ $signature }}'
        },

        init: {
            PostInit: function() {
                jQuery('#dypSelectedFiles').html('').hide();
                jQuery('#dypUploadFilesBtn').hide();
                jQuery('.dyp-fupload-processing').hide();

                document.getElementById('dypUploadFilesBtn').onclick = function() {
                    if (!dyp_fuploading) {
                        dyp_fuploading = true;
                        dyp_fuploaded_files = [];
                        jQuery('#dypSelectFilesBtn').hide();
                        jQuery('#dypUploadFilesBtn').hide();
                        jQuery('#designPrintsCard .fupload-loading').css('visibility', 'visible');
                        dypUploader.start();
                    }
                    return false;
                };
            },

            FilesAdded: function(up, files) {
                jQuery('#dypSelectedFiles').show();
                jQuery('.dyp-fupload-processing').hide();
                jQuery('#dypUploadFilesBtn').show();
                plupload.each(files, function(file) {
                    if (dyp_fupload_nmb <= fupload_allowed_nmb) {
                        document.getElementById('dypSelectedFiles').innerHTML += '<p id="dyp_' + file.id + '">' + file.name + ' (' + plupload.formatSize(file.size) + ') <b></b> <i></i></p>';
                    }
                    dyp_fupload_nmb++;
                });
                if (dyp_fupload_nmb > fupload_allowed_nmb) {
                    up.splice(fupload_allowed_nmb);
                    jQuery('#dypSelectFilesBtn').addClass('disabled');
                }
            },

            UploadProgress: function(up, file) {
                var row = document.getElementById('dyp_' + file.id);
                if (row && row.getElementsByTagName('b')[0]) {
                    row.getElementsByTagName('b')[0].innerHTML = '<span>' + file.percent + '%</span>';
                }
            },

            BeforeUpload: function(up, file) {
                var now = new Date();
                var year = now.getFullYear();
                var month = ('0' + (now.getMonth() + 1)).slice(-2);
                var day = ('0' + now.getDate()).slice(-2);
                var hours = ('0' + now.getHours()).slice(-2);
                var minutes = ('0' + now.getMinutes()).slice(-2);
                var seconds = ('0' + now.getSeconds()).slice(-2);
                var milliseconds = ('000' + now.getMilliseconds()).slice(-3);
                var unixTimestamp = Date.now();
                var timestamp = year + '-' + month + '-' + day + '-' + hours + '-' + minutes + '-' + seconds + '-' + milliseconds + '-' + unixTimestamp;
                var sanitizedName = fupload_sanitize(file.name);
                file.name = timestamp + '-' + sanitizedName;
                up.settings.multipart_params['key'] = fupload_folder + '/' + file.name;
                up.settings.multipart_params['Content-Type'] = file.type;
            },

            FileUploaded: function(uploader, file, result) {
                var ufileurl = 'https://shadowsphotoprintinguploads.s3.ap-southeast-2.amazonaws.com/' + fupload_folder + '/' + file.name;
                dyp_fuploaded_files.push(ufileurl);
            },

            UploadComplete: function(files) {
                jQuery('.dyp-fupload-processing').show();
                $.ajax({
                    method: "POST",
                    url: "{{ route('shop-upload-image') }}",
                    data: {
                        "images": dyp_fuploaded_files,
                        "_token": document.querySelector('#uploadForm [name="_token"]').getAttribute('value')
                    },
                    success: function(resp) {
                        setTimeout(function() {
                            jQuery('.dyp-fupload-processing').hide();
                            try { sessionStorage.removeItem('shadowsShopOrderMode'); } catch (e) {}
                            window.location.replace("{{ route('design-your-prints') }}");
                        }, 1500);
                    }
                });
            },

            Error: function(up, err) {
                alert('Upload interrupted. Retrying...');
            }
        }
    });
    dypUploader.init();
</script>
@endsection