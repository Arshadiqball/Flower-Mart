@php
if(!isset($seo)){
$info=request()->path(); 
$seo=App\Models\SeoMetaTag::where('page_url',$info)->first();
}
$description=$seo?->meta_description;
$keyword=$seo?->meta_keywords??$seo?->meta_keyword;

$title = !empty($seo->meta_title) ? $seo->meta_title : ($page_heading ?? '');


$schemaCode  = $seo?->schema_code; 

// default fallback image
$image = asset('front_end/assets/images/favicon/apple-icon-180x180.png');

// Detect route and get image dynamically
$currentRoute = Route::currentRouteName();

if ($currentRoute === 'productdetails' && isset($seo)) {
    // product image (first image only)
    $images = json_decode($seo->product_image ?? '') ?? [];
    if (count($images) > 0) {
        $image = get_uploaded_image_url($images[0], 'product_image_upload_dir');
    }
} elseif ($currentRoute === 'blog-detail' && isset($seo)) {
    // blog image
    if (!empty($seo->blog_image)) {
        $image = $seo->blog_image;
    }
} elseif ($currentRoute === 'category.product' && isset($seo)) {
    // category image
    if (!empty($seo->image)) {
        $image = $seo->image;
    }
} elseif ($currentRoute === 'occasion.products' && isset($seo)) {
    // category image
    if (!empty($seo->image)) {
        $image = $seo->image;
    }
}
elseif ($currentRoute === 'occasion.products' && isset($seo)) {
    // category image
    if (!empty($seo->image)) {
        $image = $seo->image;
    }
}
elseif ($currentRoute === 'freshflower.products' && isset($seo)) {
    // category image
    if (!empty($seo->image)) {
        $image = $seo->image;
    }
}

@endphp
<title>{{$title}}</title>
<meta name="description" content="{{$description}}">
<meta name="keywords" content="{{$keyword}}">

        <meta property="og:type" content="website" />
        <!-- <meta property="og:image" content="{{ asset('') }}front_end/assets/images/favicon/apple-icon-180x180.png" /> -->
        <meta property="og:image" content="{{ $image }}" />
        <meta property="og:url" content="{{ url()->current() }}" />
        <meta property="og:title" content="{{$title}}" />
        <meta property="og:description" content="{{$description}}" />
        <meta property="twitter:card" content="summary_large_image" />
        <meta property="twitter:url" content="{{ url()->current() }}" />
        <meta property="twitter:title" content="{{$title}}" />
        <meta property="twitter:description" content="{{$description}}" />
        <!-- <meta property="twitter:image" content="{{ asset('') }}front_end/assets/images/favicon/apple-icon-180x180.png" /> -->
        <meta property="twitter:image" content="{{ $image }}" />
    <!-- title -->


    {{-- Schema Code Section --}}
@section('schema')
    @if(!empty($schemaCode))
        {!! $schemaCode !!}   
    @endif
@endsection