<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Blog;
use App\Models\MonthlyEdition;
use App\Models\GiftCardCategory;
use App\Models\PhotoForSaleCategory;
use App\Models\PhotoForSaleProduct;
use App\Models\HandCraftCategory;
use App\Models\HandCraftProduct;
use App\Models\PhotoForSaleSizePrices;
use App\Services\PageDataService;
use App\Services\AfterPayService;
use App\Http\Requests\GetAQuoteRequest;
use App\Mail\QuoteMail;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Expr\FuncCall;
use App\Models\ProductCategory;
use App\Models\Newzletter;
use App\Models\Product;

class PagesController extends Controller
{
    private $PageDataServices;
    private $AfterPayService;

    public function __construct(PageDataService $PageDataService, AfterPayService $AfterPayService)
    {
        $this->PageDataServices = $PageDataService;
        $this->AfterPayService = $AfterPayService;
    }
    public function pages(Request $request)
    {
        // Get the full path
        $path = $request->path();
        // Extract the last segment
        $segments = explode('/', $path);
        if (in_array('our-products', $segments) && end($segments) != 'our-products') {
            $cat = ProductCategory::where('name', str_replace('-', ' ', end($segments)))->select('slug')->first();

            $slug = $cat ? $cat->slug : end($segments);
        } else {
            $slug = end($segments);
        }

        // Default to 'home' if the slug is empty
        if (empty($slug)) {
            $slug = 'home';
        }
        $page_info = Page::where('slug', $slug)->with('pageSections')->first();

        if ($page_info && isset($page_info->pageSections) && !empty($page_info->pageSections)) {
            $page_content = json_decode($page_info->pageSections['content'], true);
            $page_content['slug'] = $page_info['slug'];

            if ($slug == 'home') {
                if (empty($page_content['meta_title'])) {
                    $page_content['meta_title'] = 'Photo Prints Online Australia, Professional Photographer Glenreagh NSW, Canvas Photo Printing, Shadows Photo Printing';
                }
                if (empty($page_content['meta_description'])) {
                    $page_content['meta_description'] = 'Photo Prints Online in Australia - Professional Photographer & Canvas Photo Printing in Glenreagh NSW - At Shadows Photo Printing we offer a professional photo printing by professional Photographers who take the time to check the quality of your image before we print. Contact us today.';
                }
            }

            if ($page_info['is_product_page'] == '1') {
                return view('front-end/common-product', compact('page_content', 'page_info'));
            } else {
                return view('front-end/' . $slug, compact('page_content', 'page_info'));
            }
        } else {
            abort(404);
        }
    }

    public function pages2(Request $request)
    {
        // Get the full path
        $path = $request->path();

        // Extract the last segment
        $segments = explode('/', $path);
        if (in_array('our-products', $segments) && end($segments) != 'our-products') {
            $slug = ProductCategory::where('name', str_replace('-', ' ', end($segments)))->select('slug')->first();

            $slug = $slug['slug'];
        } else {
            $slug = end($segments);
        }

        // Default to 'home' if the slug is empty
        if (empty($slug)) {
            $slug = 'home';
        }

        $page_info = Page::where('slug', 'home')->with('pageSections')->first();

        if ($page_info && isset($page_info->pageSections) && !empty($page_info->pageSections)) {
            $page_content = json_decode($page_info->pageSections['content'], true);
            $page_content['slug'] = $page_info['slug'];

            if ($slug == 'home') {
                if (empty($page_content['meta_title'])) {
                    $page_content['meta_title'] = 'Photo Prints Online Australia, Professional Photographer Glenreagh NSW, Canvas Photo Printing, Shadows Photo Printing';
                }
                if (empty($page_content['meta_description'])) {
                    $page_content['meta_description'] = 'Photo Prints Online in Australia - Professional Photographer & Canvas Photo Printing in Glenreagh NSW - At Shadows Photo Printing we offer a professional photo printing by professional Photographers who take the time to check the quality of your image before we print. Contact us today.';
                }
            }

            if ($page_info['is_product_page'] == '1') {
                return view('front-end/common-product', compact('page_content', 'page_info'));
            } else {
                return view('front-end/' . $slug, compact('page_content', 'page_info'));
            }
        } else {
            abort(404);
        }
    }

    public function blogDetail($slug)
    {
        if (str_starts_with($slug, 'the-paper-and-canvas-we-use-at-shadows')) {
            return redirect('/shop', 301);
        }

        $blog_details = Blog::with(['category', 'user'])->where('slug', $slug)->firstOrFail();

        $previousBlog = Blog::where('id', '<', $blog_details->id)
            ->where('status', '1')
            ->orderBy('id', 'desc')
            ->first();

        $nextBlog = Blog::where('id', '>', $blog_details->id)
            ->where('status', '1')
            ->orderBy('id', 'asc')
            ->first();

        $blogMeta = config("constant.blogs_meta.{$slug}") ?? ($blog_details ? config("constant.blogs_meta.{$blog_details->slug}") : null);
        if (!$blogMeta) {
            foreach (config('constant.blogs_meta', []) as $key => $meta) {
                if (str_starts_with($slug, $key) || str_starts_with($key, $slug)) {
                    $blogMeta = $meta;
                    break;
                }
            }
        }

        $defaultDesc = \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($blog_details->description)), 160);
        $page_content = [
            'meta_title' => $blogMeta['meta_title'] ?? ($blog_details->title . ' | Shadows Photo Printing'),
            'meta_description' => $blogMeta['meta_description'] ?? $defaultDesc,
        ];

        return view('front-end/blog_detail', compact('blog_details', 'previousBlog', 'nextBlog', 'page_content'));
    }

    public function blogs()
    {
        $page_info = Page::where('slug', 'blogs')->with('pageSections')->first();
        $page_content = [
            'meta_title' => 'Blog New | Photo Prints Online | Shadows Photo Printing',
            'meta_description' => 'Have a passion for photography and want to learn more? Explore our blogfor tips and ideas to capture stunning shots. Read our tips here!',
            'photo_printing_blog_title' => 'Shadows Affordable Memories Blog',
            'slug' => 'blogs',
        ];

        if ($page_info && !empty($page_info->pageSections)) {
            $cms = json_decode($page_info->pageSections['content'], true) ?: [];
            $page_content = array_merge($page_content, $cms);
            $page_content['meta_title'] = !empty($cms['meta_title']) ? $cms['meta_title'] : 'Blog New | Photo Prints Online | Shadows Photo Printing';
            $page_content['meta_description'] = !empty($cms['meta_description']) ? $cms['meta_description'] : 'Have a passion for photography and want to learn more? Explore our blogfor tips and ideas to capture stunning shots. Read our tips here!';
            if (empty($page_content['photo_printing_blog_title'])) {
                $page_content['photo_printing_blog_title'] = 'Shadows Affordable Memories Blog';
            }
            $page_content['slug'] = 'blogs';
        }

        return view('front-end.blogs', compact('page_content', 'page_info'));
    }

    public function shadowsMonthly()
    {
        $page_info = Page::where('slug', 'blogs')->with('pageSections')->first();
        $page_content = [
            'meta_title' => 'Shadows Monthly | Photography Tips, Stories & Inspiration',
            'meta_description' => 'Explore Shadows Monthly for photography tips, printing advice, family stories, product guides and inspiring stories from Shadows Photo Printing.',
            'photo_printing_blog_title' => 'Shadows Monthly',
            'slug' => 'shadows-monthly',
        ];

        if ($page_info && !empty($page_info->pageSections)) {
            $cms = json_decode($page_info->pageSections['content'], true) ?: [];
            $page_content = array_merge($page_content, $cms);
            $page_content['meta_title'] = !empty($cms['shadows_monthly_meta_title']) ? $cms['shadows_monthly_meta_title'] : 'Shadows Monthly | Photography Tips, Stories & Inspiration';
            $page_content['meta_description'] = !empty($cms['shadows_monthly_meta_description']) ? $cms['shadows_monthly_meta_description'] : 'Explore Shadows Monthly for photography tips, printing advice, family stories, product guides and inspiring stories from Shadows Photo Printing.';
            $page_content['slug'] = 'shadows-monthly';
        }

        return view('front-end.shadows-monthly', compact('page_content', 'page_info'));
    }

    public function monthlyEditionDetail($slug)
    {
        $edition = MonthlyEdition::published()
            ->with([
                'blogs' => function ($query) {
                    $query->where('status', '1')->with(['category', 'user']);
                },
                'sections',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $published = MonthlyEdition::published()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->orderByDesc('published_at')
            ->get(['id', 'title', 'slug', 'month', 'year']);

        $currentIndex = $published->search(fn ($item) => (int) $item->id === (int) $edition->id);
        $previousEdition = $currentIndex !== false ? $published->get($currentIndex + 1) : null;
        $nextEdition = $currentIndex !== false && $currentIndex > 0 ? $published->get($currentIndex - 1) : null;
        $editionNumber = $currentIndex !== false
            ? $published->count() - $currentIndex
            : null;

        $sectionsBeforeFeatured = $edition->sections
            ->where('placement', '!=', 'after_featured')
            ->values();
        $sectionsAfterFeatured = $edition->sections
            ->where('placement', 'after_featured')
            ->values();
        $hasMagazineSections = $edition->sections->isNotEmpty();

        $sectionText = $edition->sections->pluck('content')->implode(' ');
        $legacyText = ($edition->welcome_note ?? '') . ' ' . ($edition->intro ?? '') . ' ' . ($edition->editor_note ?? '');
        $wordCount = str_word_count(strip_tags(
            $hasMagazineSections ? $sectionText : $legacyText
        ));
        $readMinutes = max(3, (int) ceil($wordCount / 200) + ($edition->blogs->count() * 2));

        $metaSource = $hasMagazineSections
            ? ($edition->sections->first()->content ?? '')
            : ($edition->welcome_note ?: ($edition->intro ?? ''));

        $page_content = [
            'meta_title' => $edition->title . ' | Shadows Monthly',
            'meta_description' => \Illuminate\Support\Str::limit(
                strip_tags(html_entity_decode($metaSource)),
                160
            ),
        ];

        return view('front-end.monthly_edition_detail', compact(
            'edition',
            'page_content',
            'previousEdition',
            'nextEdition',
            'editionNumber',
            'readMinutes',
            'hasMagazineSections',
            'sectionsBeforeFeatured',
            'sectionsAfterFeatured'
        ));
    }

    public function PhotosForSale(Request $request, $slug = null)
    {
        $page_content = [
            "meta_title" => config('constant.pages_meta.photos_for_sale.meta_title'),
            "meta_description" => config('constant.pages_meta.photos_for_sale.meta_description')
        ];

        if ($slug == null) {
            $products = PhotoForSaleProduct::paginate(10);
            $currentCategory = null;
        } else {
            $caregory = PhotoForSaleCategory::where('slug', $slug)->first();
            $products = PhotoForSaleProduct::where('category_id', $caregory ? $caregory->id : 0)->paginate(10);
            $currentCategory = $caregory;
            $catMeta = config("constant.photos_for_sale_meta.{$slug}") ?? ($caregory ? config("constant.photos_for_sale_meta.{$caregory->slug}") : null);
            if (!$catMeta) {
                foreach (config('constant.photos_for_sale_meta', []) as $key => $meta) {
                    if (str_starts_with($slug, $key) || str_starts_with($key, $slug)) {
                        $catMeta = $meta;
                        break;
                    }
                }
            }
            $defaultTitle = ($caregory ? ucwords(str_replace(['-', '_'], ' ', $caregory->product_title ?? $caregory->slug)) : ucwords(str_replace(['-', '_'], ' ', (string) $slug))) . ' | Shadows Photo Printing';
            $page_content = [
                "meta_title" => $catMeta['meta_title'] ?? $defaultTitle,
                "meta_description" => $catMeta['meta_description'] ?? config('constant.pages_meta.photos_for_sale.meta_description')
            ];
        }

        $productCategories = PhotoForSaleCategory::get();

        return view('front-end/photos-for-sale', compact('products', 'productCategories', 'page_content', 'currentCategory'));
    }

    public function PhotosForSaleDetails($slug = null)
    {
        $productDetails = PhotoForSaleProduct::where('slug', $slug)->first();

        // Get unique size_id records with their size names for the given product_id
        $uniqueSizeRecords = PhotoForSaleSizePrices::with('getSizeById')->select('size_id')
            ->where('product_id', $productDetails->id)
            ->groupBy('size_id')
            ->get();

        $uniqueTyepeRecords = PhotoForSaleSizePrices::with('getTypeById')->select('type_id')
            ->where('product_id', $productDetails->id)
            ->groupBy('type_id')
            ->get();

        $photoForSaleSizePricesData = PhotoForSaleSizePrices::where('product_id', $productDetails->id)->get();

        $relatedProduct = PhotoForSaleProduct::where('slug', '!=', $slug)->paginate(10);

        $productName = trim($productDetails->product_title ?? '') ?: ucwords(str_replace('-', ' ', (string) $slug));
        $metaTitle = !empty($productDetails->meta_title)
            ? $productDetails->meta_title
            : ($productName . ' – Inspirational Photo Prints & Canvas | Shadows');

        $metaDescription = !empty($productDetails->meta_description)
            ? $productDetails->meta_description
            : ('Shop “' . $productName . '” inspirational artwork as a high-quality photo print or canvas. Available in multiple sizes to suit your home or space.');

        $page_content = [
            "meta_title" => $metaTitle,
            "meta_description" => $metaDescription
        ];

        return view('front-end/photos-for-sale-details', compact('productDetails', 'relatedProduct', 'uniqueSizeRecords', 'uniqueTyepeRecords', 'photoForSaleSizePricesData', 'page_content'));
    }


    public function handCraftDetails($slug = null)
    {

        $productDetails = HandCraftProduct::where('slug', $slug)->first();
        $relatedProduct = HandCraftProduct::where('slug', '!=', $slug)->paginate(10);
        $page_content = ["meta_title" => $productDetails['slug'] . ' | Shadows Photo Printing', "meta_description" => $productDetails['product_description']];
        return view('front-end/hand-craft-details', compact('productDetails', 'relatedProduct', 'page_content'));
    }


    public function PhotoForSaleByCategory($slug) {}

    public function giftCard()
    {
        $blogs =  GiftCardCategory::get();
        $page_content = ["meta_title" => config('constant.pages_meta.gift_card.meta_title'), "meta_description" => config('constant.pages_meta.gift_card.meta_description')];

        return view('front-end/giftcard', compact('blogs', 'page_content'));
    }

    public function handCraft($slug = null)
    {
        $page_content = [];

        if ($slug == null) {
            $page_content = [
                "meta_title" => config('constant.pages_meta.hand_craft.meta_title'),
                "meta_description" => config('constant.pages_meta.hand_craft.meta_description')
            ];
            $products = HandCraftProduct::paginate(10);
            $currentCategory = null;
        } else {
            $caregory = HandCraftCategory::where('slug', $slug)->first();
            $products = HandCraftProduct::where('category_id', $caregory ? $caregory->id : 0)->paginate(10);
            $currentCategory = $caregory;
            $page_content = [
                "meta_title" => ($caregory ? $caregory->name : ucwords(str_replace('-', ' ', $slug))) . ' | Shadows Photo Printing',
                "meta_description" => $caregory->name ?? config('constant.pages_meta.hand_craft.meta_description')
            ];
        }

        $productCategories = HandCraftCategory::get();

        return view('front-end/hand-craft', compact('products', 'productCategories', 'page_content', 'currentCategory'));
    }


    public function giftCard_detail($slug)
    {
        $blog_detail = GiftCardCategory::where(["slug" => $slug])->first();
        if (!$blog_detail) {
            abort(404);
        }
        $related_products =  GiftCardCategory::where("slug", "!=", $slug)->get();
        $giftMeta = config("constant.gift_cards_meta.{$slug}") ?? ($blog_detail ? config("constant.gift_cards_meta.{$blog_detail->slug}") : null);
        if (!$giftMeta) {
            foreach (config('constant.gift_cards_meta', []) as $key => $meta) {
                if (str_starts_with($slug, $key) || str_starts_with($key, $slug)) {
                    $giftMeta = $meta;
                    break;
                }
            }
        }
        $defaultTitle = ($blog_detail ? ucwords(str_replace(['-', '_'], ' ', $blog_detail->product_title ?? $blog_detail['slug'])) : ucwords(str_replace(['-', '_'], ' ', (string) $slug))) . ' | Shadows Photo Printing';
        $defaultDesc = !empty($blog_detail['product_description']) ? $blog_detail['product_description'] : config('constant.pages_meta.gift_card.meta_description');

        $page_content = [
            "meta_title" => $giftMeta['meta_title'] ?? $defaultTitle,
            "meta_description" => $giftMeta['meta_description'] ?? $defaultDesc
        ];

        return view('front-end/giftcard_detail', compact('blog_detail', 'related_products', 'page_content'));
    }

    public function sendQuote(GetAQuoteRequest $request)
    {
        $email = $request->email;

        $data['name'] = $request->name;
        $data['last_name'] = $request->last_name;
        $data['phone_number'] = $request->phone_number;
        $data['requested'] = $request->requested;
        $data['message'] = $request->message;
        $data['email'] = $request->email;

        if (isset($data) && !empty($data)) {
            Mail::to(env('ADMIN_MAIL'))->send(new QuoteMail($data));
        }
        return redirect()->back()->with('success', 'Quote message sent successfully.');
    }

    // public function giftcardSearch(Request $request){
    //    dd($request->all());
    // }

    public function promotions()
    {
        $newzletter = Newzletter::where(['is_active' => '1'])->get();
        $page_content = [
            "meta_title" => config('constant.promotions_meta.index.meta_title', 'Photo Printing Promotions & Special Offers | Shadows Photo Printing'),
            "meta_description" => config('constant.promotions_meta.index.meta_description', 'Discover the latest photo printing promotions and special offers from Shadows Photo Printing. Save on photo prints, canvas prints and more.')
        ];
        return view('front-end.newz_letter', compact('newzletter', 'page_content'));
    }

    public function promotionDetail($slug)
    {
        $decoded = urldecode($slug);
        if (
            str_contains($decoded, 'unsubscribe') ||
            str_contains($decoded, 'update_profile') ||
            str_contains($decoded, '{') ||
            str_contains($decoded, '}')
        ) {
            return redirect('/', 301);
        }

        $promotionDetail = Newzletter::where(['slug' => $slug, 'is_active' => '1'])->first();
        if (!$promotionDetail) {
            abort(404);
        }

        $previousPromotion = Newzletter::where('id', '<', $promotionDetail->id)
            ->where('is_active', '1')
            ->orderBy('id', 'desc')
            ->first();

        $nextPromotion = Newzletter::where('id', '>', $promotionDetail->id)
            ->where('is_active', '1')
            ->orderBy('id', 'asc')
            ->first();

        $promoMeta = config("constant.promotions_meta.{$slug}");
        $defaultTitle = $promotionDetail->title ? ($promotionDetail->title . ' | Shadows') : (ucwords(str_replace('-', ' ', (string) $slug)) . ' | Shadows');
        $defaultDesc = !empty($promotionDetail->content)
            ? \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($promotionDetail->content)), 160)
            : 'Special promotion and offers from Shadows Photo Printing.';

        $page_content = [
            "meta_title" => $promoMeta['meta_title'] ?? $defaultTitle,
            "meta_description" => $promoMeta['meta_description'] ?? $defaultDesc
        ];

        return view('front-end.newz_letter_detail', compact('promotionDetail', 'page_content', 'previousPromotion', 'nextPromotion'));
    }

    public function bulkprints()
    {
        $productCategories = ProductCategory::where('slug', '!=', 'photos-for-sale')->where('slug', '!=', 'gift-card')->where('slug', '!=', 'hand-craft')->where('slug', '!=', 'test-print')->where('slug', '!=', 'test')->get();
        $products = Product::paginate(10);

        $page_content = ["meta_title" => "Bulk prints", "meta_description" => "Bulk prints"];
        return view('front-end.bulkprints', compact('productCategories', 'page_content', 'products'));
    }

    public function bulkprints_details($slug)
    {
        $related_products = [];
        $productDetails = Product::where('slug', $slug)->first();
        if (isset($productDetails) && !empty($productDetails)) {
            $category_id = $productDetails->category_id;
            $related_products = Product::where('category_id', $category_id)->get();
        }
        $page_content = ["meta_title" => "Bulk prints details", "meta_description" => "Bulk prints details"];
        return view('front-end.bulkprints-details', compact('productDetails', 'page_content', 'related_products'));
    }

    public function downloadPDF()
    {
        $filePath = public_path('pdf/PhotoBingo10.pdf'); // PDF file path
        // Check if the file exists
        if (file_exists($filePath)) {
            return response()->download($filePath, 'PhotoBingo10.pdf');
        } else {
            return response()->json(['error' => 'File not found.'], 404);
        }
    }
    public function accordion()
    {
        $photoGuideUrl = url('photo-printing-guide');
        $quoteUrl = url('get-a-quote');
        $shippingUrl = url('contact-us#shipping-delivery');
        $refundsUrl = url('contact-us#refunds-reprints');
        $googleReviewsUrl = 'https://www.google.com/search?q=Shadows+Affordable+Memories+Glenreagh+Reviews';
        $facebookUrl = 'https://www.facebook.com/PhotoPrintingShadowsCommunityHub';

        $items = [
            [
                'main_heading' => 'Printing Process & Quality',
                'faqs' => [
                    [
                        'title' => 'Where are your photographs printed?',
                        'content' => 'All our photographs, scrapbook pages and canvas prints are proudly printed in-house at our small family-owned business in Glenreagh, NSW, Australia.<br><br>From printing and checking through to carefully packing your order, everything is handled by the Shadows Family.<br><br>We do not outsource our printing.'
                    ],
                    [
                        'title' => 'Do you offer professional photo printing?',
                        'content' => 'Yes! As professional photographers ourselves, we understand the importance of colour, detail and consistency.<br><br>We use professional photographic printing equipment and high-quality materials to provide affordable, quality printing for families, photographers, camera clubs and scrapbookers throughout Australia and New Zealand.'
                    ],
                    [
                        'title' => 'Do you use ICC colour profiles?',
                        'content' => 'Yes. Our professional photographic printers have been calibrated and use ICC colour profiles to help maintain colour accuracy and consistency.<br><br>Our printing software automatically applies the appropriate printer colour profile during the printing process.'
                    ],
                    [
                        'title' => 'Do you make adjustments to my photographs?',
                        'content' => 'We do not automatically adjust the brightness, contrast, saturation or sharpness of your photographs.<br><br>We respect the time and effort you have put into creating and editing your images.<br><br>Any requested editing or file corrections are available as a separate paid service.'
                    ],
                    [
                        'title' => 'How should I prepare my photographs for printing?',
                        'content' => 'We recommend supplying high-quality JPEG files saved in sRGB, with the correct dimensions, resolution and aspect ratio for your selected print size.<br><br>For detailed information about colour profiles, greyscale files, image resolution, cropping and borders, please visit our <a href="' . e($photoGuideUrl) . '" style="color:#FFC205;text-decoration:underline;font-weight:600;">Photo Printing Guide</a>.'
                    ],
                    [
                        'title' => 'Can you resize, edit or correct my photographs for me?',
                        'content' => 'Yes, we offer a paid image resizing, editing and file correction service.<br><br>We will discuss the costs with you before proceeding and provide a proof for your approval.<br><br>Printing will only proceed once your proof has been approved and payment has been received.'
                    ],
                ]
            ],
            [
                'main_heading' => 'Products & Custom Orders',
                'faqs' => [
                    [
                        'title' => 'What products can I order online?',
                        'content' => 'You can order photo prints, digital scrapbook pages, handmade canvas prints, photo enlargements, posters, print bundles, handcrafted gifts and digital gift cards.'
                    ],
                    [
                        'title' => 'Do you print digital scrapbook pages?',
                        'content' => 'Yes! We print digital scrapbook pages in-house using high-quality lustre photographic paper.<br><br>We proudly support scrapbookers and memory keepers throughout Australia and New Zealand.'
                    ],
                    [
                        'title' => 'Do you offer bulk printing discounts?',
                        'content' => 'Yes! We offer bulk discounts on selected printing products, including photo prints, scrapbook pages, canvas prints, photo enlargements and posters.<br><br>You can also combine eligible print sizes within your order.'
                    ],
                    [
                        'title' => 'Can I order a custom print size?',
                        'content' => 'Yes! If you require a print size that isn\'t listed on our website, please complete our <a href="' . e($quoteUrl) . '" style="color:#FFC205;text-decoration:underline;font-weight:600;">Get a Quote</a> form and we will get back to you with pricing.'
                    ],
                ]
            ],
            [
                'main_heading' => 'Shipping & Delivery',
                'faqs' => [
                    [
                        'title' => 'How long will it take to receive my order?',
                        'content' => 'Printing and preparation typically take 1–4 business days, depending on the size and complexity of your order.<br><br>Delivery time is additional and depends on your location and selected shipping service.'
                    ],
                    [
                        'title' => 'Do you ship throughout Australia and New Zealand?',
                        'content' => 'Yes! We proudly print, pack and dispatch orders from our family business in Glenreagh, NSW, to customers throughout Australia and New Zealand.'
                    ],
                    [
                        'title' => 'How much does shipping cost?',
                        'content' => 'We offer flat-rate shipping throughout Australia, with Standard and Express Post options available.<br><br>For New Zealand orders, please check the available shipping options at checkout.<br><br>Please visit our <a href="' . e($shippingUrl) . '" style="color:#FFC205;text-decoration:underline;font-weight:600;">Shipping &amp; Delivery information</a> for current postage rates.'
                    ],
                    [
                        'title' => 'Does Express Post mean my order will be printed sooner?',
                        'content' => 'Express Post applies to the delivery of your order. Our usual printing and processing times still apply.<br><br>If you require your order by a particular date, please <a href="' . e(url('contact-us')) . '" style="color:#FFC205;text-decoration:underline;font-weight:600;">contact us</a> before placing your order.'
                    ],
                    [
                        'title' => 'Can I collect my order in person?',
                        'content' => 'Yes! We offer free in-store collection for all online orders from our shop at 21 Boundary Street, Glenreagh NSW 2450.<br><br>We will let you know when your order is ready for collection.'
                    ],
                    [
                        'title' => 'Will I receive tracking information?',
                        'content' => 'Yes. Once your order has been dispatched, we will email you your tracking details.'
                    ],
                    [
                        'title' => 'What happens if my order is damaged or lost in the mail?',
                        'content' => 'Please contact us with your order number so we can assist you.<br><br>If your order arrives damaged, please include photographs of the damage where possible.<br><br>For further information, please visit our <a href="' . e($refundsUrl) . '" style="color:#FFC205;text-decoration:underline;font-weight:600;">Refunds &amp; Reprints Policy</a>.'
                    ],
                ]
            ],
            [
                'main_heading' => 'Customer Reviews & Trust',
                'faqs' => [
                    [
                        'title' => 'Where can I read customer reviews?',
                        'content' => 'We understand that ordering from a business for the first time can feel a little uncertain.<br><br>You are welcome to read genuine feedback from our customers on Google and Facebook:<br><br><a href="' . e($googleReviewsUrl) . '" target="_blank" rel="noopener noreferrer" style="color:#FFC205;text-decoration:underline;font-weight:600;">Read Our Google Reviews</a> &nbsp;|&nbsp; <a href="' . e($facebookUrl) . '" target="_blank" rel="noopener noreferrer" style="color:#FFC205;text-decoration:underline;font-weight:600;">Visit Our Facebook Page</a>'
                    ],
                    [
                        'title' => 'Why choose Shadows Affordable Memories?',
                        'content' => 'We\'re a small family-owned business based in Glenreagh, NSW.<br><br>When you contact us, you\'re speaking directly with the people behind Shadows. We personally look after your printing, checking and packing, and we\'re always happy to help if you have any questions.<br><br>We take pride in providing affordable, quality printing and genuine personal service.<br><br><strong>If we stuff up – we pay for it!</strong>'
                    ],
                ]
            ],
            [
                'main_heading' => 'Care Instructions',
                'faqs' => [
                    [
                        'title' => 'How should I care for my canvas print?',
                        'content' => 'Keep your canvas away from direct sunlight, excessive heat and humid environments.<br><br>Gently remove dust using a soft, dry cloth. Avoid using water, cleaning products or abrasive materials.'
                    ],
                    [
                        'title' => 'How should I care for my photographic prints and scrapbook pages?',
                        'content' => 'Handle your prints with clean, dry hands and avoid touching the printed surface where possible.<br><br>Store your photographs and scrapbook pages away from direct sunlight, moisture and excessive heat.<br><br>We recommend using photo-safe albums and storage materials to help protect your memories.'
                    ],
                ]
            ],
        ];

        $page_info = Page::where('slug', 'faqs')->with('pageSections')->first();
        $page_content = [
            'meta_title' => config('constant.pages_meta.faqs.meta_title', 'Help & FAQs | Shadows Photo Printing'),
            'meta_description' => config('constant.pages_meta.faqs.meta_description', 'Find answers to frequently asked questions about photo printing, canvas prints, ordering, delivery, and more. Learn how Shadows Photo Printing helps you turn favourite images into lasting prints.'),
            'faqs_banner_title' => 'Frequently Asked Questions',
            'faqs_banner_subtitle' => 'Answers to common questions about our printing process, ordering, shipping, and care.',
            'slug' => 'faqs',
        ];

        if ($page_info && !empty($page_info->pageSections)) {
            $cms = json_decode($page_info->pageSections['content'], true) ?: [];
            $page_content = array_merge($page_content, $cms);
            if (empty($page_content['meta_title'])) {
                $page_content['meta_title'] = config('constant.pages_meta.faqs.meta_title', 'Help & FAQs | Shadows Photo Printing');
            }
            if (empty($page_content['meta_description'])) {
                $page_content['meta_description'] = config('constant.pages_meta.faqs.meta_description', 'Find answers to frequently asked questions about photo printing, canvas prints, ordering, delivery, and more. Learn how Shadows Photo Printing helps you turn favourite images into lasting prints.');
            }
            if (empty($page_content['faqs_banner_title'])) {
                $page_content['faqs_banner_title'] = 'Frequently Asked Questions';
            }
            if (empty($page_content['faqs_banner_subtitle'])) {
                $page_content['faqs_banner_subtitle'] = 'Answers to common questions about our printing process, ordering, shipping, and care.';
            }
            $page_content['slug'] = 'faqs';
        }

        return view('front-end.faq', compact('items', 'page_content'));
    }

    public function moreInfo()
    {
        $page_content = [
            'meta_title' => 'More Info - Shadows Photo Printing & Gift Shop',
            'meta_description' => 'Learn more about our professional photography services, high-quality prints, and commitment to preserving your precious memories.',
            'slug' => 'more-info'
        ];

        return view('front-end.more-info', compact('page_content'));
    }
}
