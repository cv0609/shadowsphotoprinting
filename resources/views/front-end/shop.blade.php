@extends('front-end.layout.main')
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

<div class="banner-slider fade-slider">

    @foreach ($page_content['shop_banner'] as $image)
    <div>
        <div class="image">


            <div class="slider-wrapper">
                <img src="{{ asset($image) }}" alt="{{ pathinfo($image, PATHINFO_FILENAME) }}">
                {{-- <img src="assets/images/Wp2print-starter-2.jpg" alt=""> --}}
            </div>
        </div>
    </div>
    @endforeach

    {{-- <div>
        <div class="image">
            <div class="slider-wrapper">
                <img src="assets/images/Wp2print-starter-3.jpg" alt="">
            </div>
        </div>
    </div> --}}
</div>
<!-- HERO SECTION -->

<section class="instructions">
    <h1 class="seo-visually-hidden">Shop Photo Prints</h1>
    <div class="container">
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
                                <div class="fupload-processing mt-2" style="display: none; color: #F5F5F2">Processing images...</div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="shop-design-prints-card" id="designPrintsCard">
                    <div class="uploading">
                        <div class="uploading-img">
                            <h3 class="order-option-title">Design Your Prints</h3>
                            <p class="order-option-subtitle">Need help sizing your images? Preview and adjust them before you order.</p>
                            <p class="order-option-legacy-note">Please select images for uploading:</p>
                            <input type="file" id="dypFileInput" accept="image/jpeg,image/png,image/webp,image/gif" multiple style="display: none;" />
                            <div id="dypSelectedFiles"></div>
                            <p class="order-option-steps-hint">Step 1: Select images &rarr; Step 2: Upload images</p>
                            <div class="order-option-actions">
                                <a id="dypSelectFilesBtn" href="javascript:;" class="button dyp-card-btn">Select images</a>
                                <a id="dypUploadFilesBtn" href="javascript:;" class="button dyp-card-btn" style="display: none;">Upload images</a>
                                @if(Session::has('temImages') && count(Session::get('temImages')) > 0)
                                    <a href="{{ route('design-your-prints') }}" class="button dyp-card-btn" style="background-color: #FFC205; color: #111111;">
                                        Continue ({{ count(Session::get('temImages')) }} uploaded)
                                    </a>
                                @endif
                            </div>
                            <div id="dypUploadProcessing" class="mt-2" style="display: none; color: #F5F5F2">Processing images...</div>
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

            <style>
                .shop-back-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    color: #FFC205;
                    background: rgba(255, 194, 5, 0.12);
                    border: 1px solid #FFC205;
                    padding: 8px 16px;
                    border-radius: 4px;
                    font-size: 14px;
                    font-weight: 700;
                    line-height: 1.2;
                    text-decoration: none;
                    cursor: pointer;
                    transition: background-color 0.15s ease, color 0.15s ease;
                }

                .shop-back-link .shop-back-arrow {
                    font-size: 16px;
                    line-height: 1;
                    display: inline-block;
                    transform: translateY(-1px);
                }

                .shop-back-link:hover {
                    background: #FFC205;
                    color: #111111;
                    text-decoration: none;
                }

                .shop-order-options-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 24px;
                    align-items: stretch;
                    margin-bottom: 32px;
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
                    padding: 24px 20px;
                    border: 1px solid #C1C1C1;
                    text-align: center;
                    display: flex;
                    flex-direction: column;
                    justify-content: flex-start;
                    align-items: center;
                }

                .shop-order-options-grid .order-option-title {
                    margin: 0 0 10px;
                    font-size: 1.3rem;
                    font-weight: 700;
                    color: #F5F5F2;
                }

                .shop-order-options-grid .order-option-subtitle {
                    margin: 0 0 12px;
                    color: #e6e6e6;
                    font-size: 16px;
                    line-height: 24px;
                }

                .shop-order-options-grid .order-option-legacy-note {
                    margin: 0 0 10px;
                    color: #e6e6e6;
                    font-size: 14px;
                    line-height: 20px;
                }

                .shop-order-options-grid #selectedFiles,
                .shop-order-options-grid #selectedFiles *,
                .shop-order-options-grid #dypSelectedFiles,
                .shop-order-options-grid #dypSelectedFiles * {
                    color: #FFC205;
                }

                .shop-order-options-grid #selectedFiles,
                .shop-order-options-grid #dypSelectedFiles {
                    width: 100%;
                    max-height: 160px;
                    overflow-y: auto;
                    margin-bottom: 10px;
                    padding-right: 4px;
                }

                .shop-instructions-widget .tinymce,
                .shop-instructions-widget .tinymce li,
                .shop-instructions-widget .tinymce p {
                    color: #e6e6e6;
                }

                .shop-order-options-grid .order-option-steps-hint {
                    margin: 4px 0 10px;
                    color: #cbd5e1;
                    font-size: 13px;
                    line-height: 18px;
                }

                .shop-order-options-grid .order-option-actions {
                    margin-top: auto;
                    padding-top: 8px;
                    display: flex;
                    flex-wrap: wrap;
                    justify-content: center;
                    gap: 8px;
                }

                .shop-order-options-grid a.dyp-card-btn {
                    background-color: #69794E;
                    border: 0;
                    border-radius: 0;
                    display: inline-block;
                    cursor: pointer;
                    color: #F5F5F2;
                    font-weight: 700;
                    padding: 8px 16px;
                    line-height: 24px;
                    text-decoration: none;
                    text-shadow: 0 -1px 0 rgba(0, 0, 0, .1);
                    transition: background-color .2s ease-in-out;
                }

                .shop-order-options-grid a.dyp-card-btn:hover {
                    background-color: #57663f;
                    color: #ffffff;
                }

                @media (max-width: 767px) {
                    .shop-order-options-grid {
                        grid-template-columns: 1fr;
                        gap: 16px;
                    }
                }
            </style>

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

                    // Design Your Prints upload elements
                    var dypFileInput = document.getElementById('dypFileInput');
                    var dypSelectedFiles = document.getElementById('dypSelectedFiles');
                    var dypSelectBtn = document.getElementById('dypSelectFilesBtn');
                    var dypUploadBtn = document.getElementById('dypUploadFilesBtn');
                    var dypProcessing = document.getElementById('dypUploadProcessing');
                    var dypPendingFiles = [];

                    if (!grid || !selectCard || !designCard || !selectedFiles || !backWrap || !backBtn) return;

                    function hasFiles() {
                        return selectedFiles.children.length > 0 || dypPendingFiles.length > 0;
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

                    // Design Your Prints: Select images -> Upload images -> Redirect to /design-your-prints
                    if (dypSelectBtn && dypFileInput) {
                        dypSelectBtn.addEventListener('click', function() {
                            dypFileInput.click();
                        });

                        dypFileInput.addEventListener('change', function() {
                            var files = Array.prototype.slice.call(dypFileInput.files || []);
                            if (!files.length) return;
                            dypPendingFiles = dypPendingFiles.concat(files);
                            dypFileInput.value = '';

                            if (dypSelectedFiles) {
                                dypSelectedFiles.innerHTML = dypPendingFiles.map(function(f) {
                                    var kb = Math.max(1, Math.round(f.size / 1024));
                                    var label = kb >= 1024 ? (f.size / (1024 * 1024)).toFixed(1) + ' mb' : kb + ' kb';
                                    return '<div>' + f.name.replace(/</g, '&lt;') + ' (' + label + ')</div>';
                                }).join('');
                            }
                            if (dypUploadBtn) dypUploadBtn.style.display = 'inline-block';
                            setMode('design');
                        });
                    }

                    if (dypUploadBtn) {
                        dypUploadBtn.addEventListener('click', function() {
                            if (!dypPendingFiles.length) return;
                            dypUploadBtn.style.pointerEvents = 'none';
                            dypSelectBtn.style.pointerEvents = 'none';
                            if (dypProcessing) dypProcessing.style.display = 'block';

                            var fd = new FormData();
                            dypPendingFiles.forEach(function(f) {
                                fd.append('files[]', f, f.name);
                            });

                            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                            fetch("{{ route('design-your-prints.upload-temp') }}", {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
                                },
                                body: fd
                            })
                            .then(function(r) { return r.json(); })
                            .then(function(data) {
                                if (!data.error) {
                                    try { sessionStorage.removeItem(STORAGE_KEY); } catch (e) {}
                                    window.location.href = "{{ route('design-your-prints') }}";
                                } else {
                                    alert(data.message || 'Upload failed.');
                                    dypUploadBtn.style.pointerEvents = '';
                                    dypSelectBtn.style.pointerEvents = '';
                                    if (dypProcessing) dypProcessing.style.display = 'none';
                                }
                            })
                            .catch(function() {
                                alert('Network error while uploading images.');
                                dypUploadBtn.style.pointerEvents = '';
                                dypSelectBtn.style.pointerEvents = '';
                                if (dypProcessing) dypProcessing.style.display = 'none';
                            });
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
    $('.fade-slider').slick({
        autoplay: true,
        dots: true,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear'
    });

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
</script>
@endsection