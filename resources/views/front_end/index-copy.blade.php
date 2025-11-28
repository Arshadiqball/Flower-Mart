@extends('front_end.template.layout')

@section('schema')
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Flowers Mart",
        "url": "https://flowersmart.ae/",
        "logo": "https://flowersmart.ae/public/front_end/assets/images/logo.webp",
        "image": "https://flowersmart.ae/public/front_end/assets/images/logo.webp",
        "telephone": "+971585809960",
        "email": "info@flowersmart.ae",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Al Barsha, Street 12",
            "addressLocality": "Dubai",
            "postalCode": "00000",
            "addressCountry": "AE"
        },
        "sameAs": [
            "https://www.facebook.com/people/Flowersmartae/61578635454787/",
            "https://x.com/@uaeflowersmart",
            "https://www.linkedin.com/company/flowersmartuae?trk=public_post_feed-actor-name",
            "https://www.instagram.com/uaeflowersmart/"
        ]
    }
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "url": "https://flowersmart.ae/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://flowersmart.ae/search?query={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Flower Shop",
      "item": "https://flowersmart.ae/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Flower Delivery Dubai",
      "item": "https://flowersmart.ae/flower-delivery-dubai"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Flower Delivery Abu Dhabi",
      "item": "https://flowersmart.ae/flower-delivery-abu-dhabi"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "Flower Delivery Sharjah",
      "item": "https://flowersmart.ae/flower-delivery-sharjah"
    },
    {
      "@type": "ListItem",
      "position": 5,
      "name": "Flowers Shop Ajman",
      "item": "https://flowersmart.ae/flowers-shop-ajman"
    },
    {
      "@type": "ListItem",
      "position": 6,
      "name": "Flower Shop Umm Al Quwain",
      "item": "https://flowersmart.ae/flower-shop-umm-al-quwain"
    },
    {
      "@type": "ListItem",
      "position": 7,
      "name": "Flowers Shop Ras Al Khaimah",
      "item": "https://flowersmart.ae/flowers-shop-ras-al-khaimah"
    },
    {
      "@type": "ListItem",
      "position": 8,
      "name": "Flower Shop Fujairah",
      "item": "https://flowersmart.ae/flower-shop-fujairah"
    }
  ]
}
</script>


<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Pink Rose Bouquet",
  "image": "https://dxprojects.s3.ap-southeast-1.amazonaws.com/products/175036304168546ba16d93f.jpg",
  "description": "A fresh, beautiful pink rose bouquet — 10% off — AED 130.50 (regular AED 145).",
  "sku": "pink-rose-bouquet",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "37"
  },
  "review": {
    "@type": "Review",
    "reviewRating": {
      "@type": "Rating",
      "ratingValue": "5",
      "bestRating": "5"
    },
    "author": {
      "@type": "Person",
      "name": "Aisha Al Mansoori"
    },
    "reviewBody": "Absolutely stunning bouquet and fast delivery — will order again!"
  },
  "offers": {
    "@type": "Offer",
    "priceCurrency": "AED",
    "price": "130.50",
    "priceValidUntil": "2025-08-31",
    "availability": "https://schema.org/InStock",
    "url": "https://flowersmart.ae/product/pink-rose-bouquet",
    "shippingDetails": {
      "@type": "OfferShippingDetails",
      "shippingRate": {
        "@type": "MonetaryAmount",
        "value": "15.00",
        "currency": "AED"
      },
      "shippingDestination": {
        "@type": "DefinedRegion",
        "addressCountry": "AE"
      },
      "deliveryTime": {
        "@type": "ShippingDeliveryTime",
        "handlingTime": {
          "@type": "QuantitativeValue",
          "minValue": 0,
          "maxValue": 1,
          "unitCode": "d"
        },
        "transitTime": {
          "@type": "QuantitativeValue",
          "minValue": 0,
          "maxValue": 2,
          "unitCode": "d"
        }
      }
    },
    "hasMerchantReturnPolicy": {
      "@type": "MerchantReturnPolicy",
      "applicableCountry": "AE",
      "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
      "merchantReturnDays": 2,
      "returnMethod": "https://schema.org/ReturnByMail",
      "returnFees": "https://schema.org/FreeReturn"
    }
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Florist",
  "name": "Flowers Mart",
        "image": "https://flowersmart.ae/public/front_end/assets/images/logo.webp",
  "priceRange": "AED",
  "telephone": "+971585809960",
  "email": "info@flowersmart.ae",
  "address": {
            "@type": "PostalAddress",
            "streetAddress": "Al Barsha, Street 12",
            "addressLocality": "Dubai",
            "postalCode": "00000",
            "addressCountry": "AE"
        },
  "openingHours": "Mo-Sa 10:00-17:00",
  "url": "https://flowersmart.ae/contact-us"
}
</script>


@endsection

@section('content')


    <main class="main">

        <!-- category area -->
        {{-- <div class="category-area ocation-category pt-30">
            <div class="container">
                <div class="category-slider owl-carousel owl-theme">
                    @foreach($home_page_categories as $key => $category)
                    <div class="category-item">
                        <a href="{{route('category.product',['slug'=>$category->slug])}}">
                            <div class="category-info">
                                <div class="icon">
                                    <img src="{{asset($category->image)}}" alt="{{$category->name}}">
                                </div>
                                <div class="content">
                                    <h4>{{$category->name}}</h4>
                                    <p>{{count($category->products)}} Items</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                    
                </div>
            </div>
        </div> --}}
        <!-- category area end-->


        <!-- hero slider -->
        <div class="hero-section hs-1 mt-30">
            <div class="container">
                <div class="row g-md-4">
                    <div class="col-lg-3">
                        @if ($banner=getBanner('home_place_one'))
                        <div class="hero-banner h-100 position-relative">
                            <img src="{{ $banner->banner_image }}" alt="{{$banner->name}}" style="height:100%">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}" class="theme-btn">{{$banner->button_text}}<i class="fas fa-arrow-right"></i></a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                        @endif

                    </div>
                    <div class="col-lg-9">
                        <div class="hero-slider owl-carousel owl-theme">
                            @foreach (getBanner('home_place_two',true) as $banner)
                                <div class="hero-single position: relative" style='background-image: url({{"$banner->banner_image"}});height:500px'>
                                    <div class="container">
                                        <div class="row align-items-center">
                                            <div class="col-lg-6">
                                                <div class="hero-content">
                                                    <h6 class="hero-sub-title" data-animation="fadeInUp" data-delay=".25s">
                                                        {{$banner->name}}
                                                    </h6>
                                                    <h1 class="hero-title" data-animation="fadeInRight" data-delay=".50s">
                                                        {{$banner->short_description}}
                                                    </h1>
                                                    <p data-animation="fadeInLeft" data-delay=".75s">
                                                        {!!$banner->description!!}
                                                    </p>
                                                    <div class="hero-btn" data-animation="fadeInUp" data-delay="1s">
                                                        <a href="{{$banner->button_link}}" class="theme-btn"> {{$banner->button_text}}<i
                                                                class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{$banner->button_link}}" class="overlay-link"></a>
                                </div> 
                            @endforeach
                           
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- hero slider end -->

        

        <!-- trending item -->
        <div class="product-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">Trending Items</h2>
                            <a href="{{route('category.product',['type'=>'trending'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                        @foreach ($trendings as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                      
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        


        <!-- small banner -->
        <div class="small-banner pb-50 pt-50">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="row g-4">
                     @if ($banner=getBanner('home_place_three'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif

                      @if ($banner=getBanner('home_place_four'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif

                      @if ($banner=getBanner('home_place_five'))
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="banner-item position-relative overflow-hidden">
                            <img src="{{$banner->banner_image}}" alt="">
                            <div class="banner-content">
                                <p>{{$banner->name}}</p>
                                <h3>{{$banner->short_description}}</h3>
                                <a href="{{$banner->button_link}}">{{$banner->button_text}}</a>
                            </div>
                            <a href="{{$banner->button_link}}" class="overlay-link"></a>
                        </div>
                    </div>
                    @endif
                   
                </div>
            </div>
        </div>
        <!-- small banner end -->


        <!-- product-area -->
        <div class="product-area pb-50">
            <div class="container">
                <div class="row g-4 align-items-center">
                    @if ($banner=getBanner('home_place_six'))
                    <div class="col-lg-4">
                        <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                            <div class="site-heading mb-0 pe-2">
                                <span class="site-title-tagline">{{$banner->name}}</span>
                                <h2 class="site-title">{{$banner->short_description}}</h2>
                                <p>{!!$banner->description!!}
                                </p>
                                <a href="{{$banner->button_link}}" class="theme-btn mt-0">{{$banner->button_text}} <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-8">
                        <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                            <div class="product-slider2 owl-carousel owl-theme">
                                 @foreach ($premimums as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- product-area end -->
        
        


        <!-- trending item -->
        <div class="product-area">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">New Arrivals</h2>
                            <a href="{{route('category.product',['type'=>'new-arrival'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                       @foreach ($news as $product)
                            @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        

        <!-- feature area -->
        <div class="feature-area pt-50 pb-50">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="feature-wrap">
                    <div class="row g-0">
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-truck"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Free Delivery</h4>
                                    <p>Free delivery on all orders over AED 199</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-sync"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Refunds</h4>
                                    <p>Refunds are only issued if the products are not delivered.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-wallet"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Safe Payment</h4>
                                    <p>Your transactions are 100% secure with us</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fal fa-headset"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>24/7 Support</h4>
                                    <p>Got a question? We always have a support team to help us</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- feature area end -->


        <!-- video area -->
        {{-- <div class="video-area py-100">
            <div class="container">
                  @if ($banner=getBanner('home_place_seven'))
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <div class="site-heading mb-0 wow fadeInLeft" data-wow-delay=".25s">
                            <span class="site-title-tagline">{{$banner->name}}</span>
                            <h2 class="site-title">{{$banner->short_description}}</h2>
                            <p>
                               {!!$banner->description!!}
                            </p>
                            <a href="{{$banner->button_link}}" class="theme-btn mt-20">{{$banner->button_text}} <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="video-content wow fadeInRight" data-wow-delay=".25s" style='background-image: url("{{$banner->banner_image}}")'>
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <div class="video-wrapper">
                                        <a class="play-btn popup-youtube" href="{{$banner->youtube_link}}">
                                            <i class="fas fa-play"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div> --}}
        <!-- video area end -->


        <!-- popular item -->
        <div class="product-area pb-50">
            <div class="container">
                <div class="row g-4">
                    @if ($banner=getBanner('home_place_eight'))
                    <div class="col-lg-3">
                        <div class="small-banner mt-2 wow fadeInLeft" data-wow-delay=".25s">
                            <div class="banner-item">
                                <img src="{{ $banner->banner_image }}" alt="{{$banner->name}}" style="height: 330px;object-fit:cover">
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                                <div class="site-heading-inline item-tab">
                                    <h2 class="site-title">Popular Items</h2>
                                  
                                    <ul class="nav nav-pills" id="item-tab" role="tablist">
                                        @foreach ($cats as $category)
                                            <li class="nav-item" role="presentation">
                                            <button class="nav-link {{$loop->iteration==1?'active':''}}" id="item-{{$category->id}}" data-bs-toggle="pill"
                                                data-bs-target="#pill-item-{{$category->id}}" type="button" role="tab"
                                                aria-controls="pill-item-{{$category->id}}" aria-selected="true">{{$category->name}}</button>
                                        </li> 
                                        @endforeach
                                       
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content wow fadeInUp" data-wow-delay=".25s" id="item-tabContent">
                             @foreach ($cats as $category)
                            <div class="tab-pane show {{$loop->iteration==1?'active':''}}" id="pill-item-{{$category->id}}" role="tabpanel" aria-labelledby="item-{{$category->id}}"
                                tabindex="0">
                                <div class="row g-4">
                                     @foreach ($category->products()->where('product_status',1)->where('popular',1)->where('deleted',0)->where('regular_price','!=',0)->limit(4)->get() as $product)
                         
                                    <div class="col-md-6 col-lg-3">
                                           @include('front_end.inc.product_card',$product)
                                    </div>
                        @endforeach  
                                </div>
                            </div>
                            @endforeach
                          
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- popular item end -->


        <!-- big banner -->
        <div class="big-banner">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                          @if ($banner=getBanner('home_place_nine'))
                <div class="banner-wrap" style="background-image: url({{$banner->banner_image}});">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="banner-content">
                                <div class="banner-info">
                                    <h6>{{$banner->name}}</h6>
                                    <h2>{{$banner->short_description}}</h2>
                                    <p>{!!strip_tags($banner->description)!!}</p>
                                </div>
                                <a href="{{$banner->button_link}}" class="theme-btn">{{$banner->button_text}}<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                        @endif

            </div>
        </div>
        <!-- big banner end -->

        


        <!-- trending item -->
        <div class="product-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading-inline">
                            <h2 class="site-title">Best Deal Item</h2>
                            <a href="{{route('category.product',['type'=>'best-seller'])}}">View More <i class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="product-slider owl-carousel owl-theme">
                        @foreach ($bestseller as $product)
                         
                                           @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- trending item end -->

        <!-- funfact -->
        <div class="funfact pt-50">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5">
                        <div class="funfact-product wow fadeInLeft" data-wow-delay=".25s">
                            <ul class="nav nav-underline nav-justified mb-3" id="pills-tab-plist" role="tablist">
                                <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-plist-tab1" data-bs-toggle="pill" data-bs-target="#pills-plist1" type="button" role="tab" aria-controls="pills-plist1" aria-selected="true">
                                    On Sale
                                </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-plist-tab2" data-bs-toggle="pill" data-bs-target="#pills-plist2" type="button" role="tab" aria-controls="pills-plist2" aria-selected="false">
                                    Best Seller
                                </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-plist-tab3" data-bs-toggle="pill" data-bs-target="#pills-plist3" type="button" role="tab" aria-controls="pills-plist3" aria-selected="false">
                                    Top Rated
                                </button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent-plist">
                                <div class="tab-pane fade show active" id="pills-plist1" role="tabpanel" aria-labelledby="pills-plist-tab1" tabindex="0">
                                    <div class="product-list-box">
                                        @foreach ($onsale as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                        
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-plist2" role="tabpanel" aria-labelledby="pills-plist-tab2" tabindex="0">
                                    <div class="product-list-box">
                                           @foreach ($best as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-plist3" role="tabpanel" aria-labelledby="pills-plist-tab3" tabindex="0">
                                    <div class="product-list-box">
                                          @foreach ($toprated as $product)
                                  @include('front_end.inc.product_card2')
                                      @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="funfact-content wow fadeInRight" data-wow-delay=".25s">
                            <div class="site-heading">
                                <span class="site-title-tagline">Our Funfact</span>
                                <h2 class="site-title">Order the <span>Best Flowers Online in UAE</span> for Your Loved Ones.</h2>
                                <p>
                                    At Flowers Mart, you will find flower arrangements that would touch right to the heart. Our flowers are not only presents but they are tales, feelings, and recollections wrapped into charm. When looking for flowers near me, you'll discover Flowers Mart consistently rated as a leading result due to our reputation, delivery speed, and dedication to customer satisfaction.
                                </p>
                            </div>  
                            <!--<div class="site-heading">-->
                            <!--    <span class="site-title-tagline">Our Funfact</span>-->
                            <!--    <h2 class="site-title">We Are <span>Flowersmart, Amaze</span> With Perfect Gift.</h2>-->
                            <!--    <p>-->
                            <!--        There are many variations of passages available but the majority have suffered alteration in some -->
                            <!--        form by injected humour randomised words which don't look even If you are going to use a passage-->
                            <!--        you need to be sure there isn't anything embarrassing hidden in the middle of text-->
                            <!--        slightly making this the first true generator on the you are going to use a passage believable.-->
                            <!--    </p>-->
                            <!--</div>-->
                            <div class="row g-4">
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/sale.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="50" data-speed="3000">50</span>
                                                <span class="counter-sign">k</span>
                                            </div>
                                            <h6 class="title">Total Sales </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/rate.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="90" data-speed="3000">90</span>
                                                <span class="counter-sign">k</span>
                                            </div>
                                            <h6 class="title">Happy Clients</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6">
                                    <div class="counter-box">
                                        <div class="icon">
                                            <img src="{{ asset('') }}front_end/assets/img/icon/employee.svg" alt="">
                                        </div>
                                        <div class="counter-info">
                                            <div class="counter-amount">
                                                <span class="counter" data-count="+" data-to="150" data-speed="3000">150</span>
                                                <span class="counter-sign">+</span>
                                            </div>
                                            <h6 class="title">Team Workers</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- funfact end -->


        <!-- deal area -->
        <div class="deal-area deal-bg deal-negative py-100 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading text-center mb-2">
                            <h2 class="site-title text-white">Looking for the perfect blooms at the best price? ðŸŒ¸</h2>
                            <p class="text-white">Check out our limited-time flower deals â€“ fresh, fragrant, and up to 50% Of</p>
                        </div>
                    </div>
                </div>
                <div class="product-wrap wow fadeInUp" data-wow-delay=".25s">
                    <div class="col-lg-5 mx-auto">
                        <div class="deal-countdown">
                            <div class="countdown" data-countdown="{{today()->endofWeek()->format('Y/m/d')}}"></div>
                        </div>
                    </div>
                    <div class="product-slider owl-carousel owl-theme">
                       @foreach (App\Models\ProductModel::whereHas('product_category.category', function ($q) {
                            $q->where('active', 1)->where('deleted', 0);
                        })->where('deleted',0)->where('product_status',1)->where('is_bestdeal',1)->where('regular_price','!=',0)->get() as $product)
                                  @include('front_end.inc.product_card',$product)
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- deal area end -->

    



        <!-- testimonial area -->
        <div class="testimonial-area bg ts-bg pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto wow fadeInDown" data-wow-delay=".25s">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">Testimonials</span>
                            <h2 class="site-title">What Our Client <span>Say's</span> About Us</h2>
                        </div>
                    </div>
                </div>
                <div class="testimonial-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".25s">
                    @foreach (App\Models\Testimonial::where(['deleted'=>0])->orderby('id','desc')->limit(6)->get() as $testimonial)
                  @include('front_end.inc.testimonial-card',$testimonial)
                        
                    @endforeach
                    
                </div>
            </div>
        </div>
        <!-- testimonial area end -->


        <!-- blog area -->
        <div class="blog-area pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">Our Blog</span>
                            <h2 class="site-title">Our Latest News & <span>Blog</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach (App\Models\Blog::where(['active'=>1])->where(['deleted'=>0])->orderby('id','desc')->limit(3)->get() as $blog)
                        <div class="col-md-6 col-lg-4">
                  @include('front_end.inc.blog-item',$blog)
                    </div>
                    @endforeach
                    
               
                
                </div>
            </div>
        </div>
        <!-- blog area end -->


     @include('front_end.inc.newsletter')


        <!-- brand area -->
        <div class="brand-area bg pt-50 pb-30">
            <div class="container wow fadeInUp" data-wow-delay=".25s">
                <div class="row">
                    <div class="col-12">
                        <div class="text-center">
                            <h2 class="site-title">Trusted by over <span>4.5k+</span> companies</h2>
                        </div>
                    </div>
                </div>
                <div class="brand-slider owl-carousel owl-theme">
                    @foreach (App\Models\HomeLogo::where(['deleted'=>0])->orderby('id','desc')->get() as $logo)
                         <div class="brand-item">
                        <img src="{{$logo->image }}" alt="{{$logo->image_alt }}">
                    </div>
                    @endforeach
                   
                    {{-- <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/02.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/03.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/04.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/05.png" alt="">
                    </div>
                    <div class="brand-item">
                        <img src="{{ asset('') }}front_end/assets/img/brand/06.png" alt="">
                    </div> --}}
                </div>
                
            </div>
        </div>
        <!-- brand area end -->
        
    
        
        
        <div class="product-area pt-50 pb-0">
            <div class="container">
                <!-- ✅ Wrap the content only -->
                <div id="content-wrapper" class="content-wrapper overflow-hidden row">
                    <div class="col-12">
                        <div class="homepage-readmore-content page_description wow fadeInUp" id="full-content" data-wow-delay=".25s">
                        <h2>Flowers Mart: The Home of Fresh Blooms Across the UAE</h2>
                        <p>
                            At Flowers Mart, we believe that flowers are the tale of love, joy, and beauty. Being one of the best flower shops in the UAE, we provide gorgeous flower arrangements for all events. Whether it is an anniversary and
                            birthday, love gestures, or surprise parties, our fresh flower arrangements are designed to bring smiles on your doorstep. Regardless of your need to buy flowers online or a local flower shop to surprise
                            a special someone, Flowers Mart provides excellent quality, timely delivery, and impeccable craftsmanship each time.
                        </p>
                        <h2>Emirates Catered by Flowers Mart for Flowers Delivery</h2>
                        <p>
                            Our easy <a href="https://flowersmart.ae/flower-delivery-dubai">flower delivery Dubai</a> and other Emirates guarantees your symbol of love arrives on time and is as beautiful as it was when we picked it. Flowers Mart also guarantees same-day and next-day
                            delivery to the following locations:
                        </p>
                        <p>Abu Dhabi - We provide fresh flowers all across the capital, in apartment complexes in the city, and in business districts in the middle.</p>
                        <p>Dubai - Availability of same-day delivery in Dubai in high-end locations such as Downtown, Marina, Jumeirah, and others.</p>
                        <p>Sharjah - Make birthdays, anniversaries, or even just say someone special timely delivery to offices, homes, and even party locations.</p>
                        <p>Al Ain - Infuse a bit of happiness in someone's life with a delivery of a bouquet of luxury flowers to this garden city within time.</p>
                        <p>Ras Al Khaimah - Let the occasions be highlighted and let everyone smile with the beautiful flowers sent to any location in RAK.</p>
                        <p>Fujairah - East also has fresh flowers at your doorstep.</p>
                        <p>Ajman - Our <a href="https://flowersmart.ae/flowers-shop-ajman">flower shop in Ajman</a> attends to all your flower requirements in no time and with ease.</p>
                        <p>Whichever place you are heading, we make the process of flower delivery to you fresh and beautiful, just as beautiful as you are.</p>
                        <h2>Variety of Flowers Offered by Flowers Mart for Every Occasion</h2>
                        <p>
                            Flowers Mart holds a sophisticated collection of over 400 high-end premium flowers and arrangements, especially crafted with fresh and exotic dayflowers. Whether you are feeling down or up, here we have it all in some of
                            the best collection of moods and occasions and what ushers in the perfect blend of sophistication and innovation. Whether it is receiving a newborn baby girl and we send them with pink flowers or with
                            blue flowers to give them a fresh reality of calmness we have it all.
                        </p>
                        <h3>Red Roses</h3>
                        <p>The largest display of love and passion, the red flowers rose is ideal for Valentine's Day, anniversary, or love gift.</p>
                        <h3>Lilies</h3>
                        <p>Fresh in appearance and long-lasting in freshness lilies will make a favourite birthday flower, graduation flower, or congratulations flower.</p>
                        <h3>Tulips</h3>
                        <p>Their beautiful and varied appearance represents love, love, and happiness. So vibrant and motivational, they're perfect for spring party themes, birthday party themes, etc.</p>
                        <h3>Sunflowers</h3>
                        <p>So optimistic and sure like sunflowers, they represent hope and dignity. Perfect to brighten up a person's day somewhat, motivate them, or even just provide some morale.</p>
                        <h3>Orchid</h3>
                        <p>Create a stunning impression with our orchid bouquets, which yell luxury and sophistication. Perfect for parties, celebrations, or classy showing of gratitude.</p>
                        <h3>Peonies</h3>
                        <p>
                            Beautiful and lush peonies are fashionable when selecting wedding and love affair soiree flowers. The peonies Dubai collection is the perfect complement to any present bouquet from our shop with a
                            definite luxurious, hedonistic touch.
                        </p>
                        <h3>Jubilee Flowers</h3>
                        <p>Celebrate individual success or national celebrations in style with our Jubilee-designed flower bouquets. Perfect for marking personal success or national celebrations</p>
                        <h3>White Flowers</h3>
                        <p>Symbolizing innocence and calmness, white flowers are a classy wedding, sympathy flower, or home decoration choice.</p>
                        <h3>Orange Flowers</h3>
                        <p>Elegant, spirited orange flowers are a delight and create enthusiasm. You can use them to remind about someone or show that you are eager.</p>
                        <h2>Best Occasions Handled By Flowers Mart for Superb Flowers</h2>
                        <p>We are sure that every occasion has some kind of emotion associated with it. For this reason, Flowers Mart has carefully designed bouquets for each occasion:</p>
                        <ol>
                            <li>
                                <p>Birthday: Buyers use shower of lovely flowers in tones of green, including gerberas, tulips, sunflowers, to celebrate the occasion.</p>
                            </li>
                            <li>
                                <p>Anniversaries: Red roses, orchids and lilies make beautiful blends which are symbolic signs of romance.</p>
                            </li>
                            <li>
                                <p>Mother Day: Timelessly beautiful peonies, carnations and pink blossoms to show love and admiration.</p>
                            </li>
                            <li>
                                <p>Weddings: The most beautiful decorations- spectacular wedding bouquets with spectacular white flowers and orchids.</p>
                            </li>
                            <li>
                                <p>Congratulations: Beautiful and blazing orange flowers and sunflowers in honor of achievements and milestones.</p>
                            </li>
                            <li>
                                <p>Get Well Soon: Peaceful and calm floral compositions in a bid to boost spirits and wishes of quick healing.</p>
                            </li>
                            <li>
                                <p>Sympathy &amp; Condolences: Flower arrangements that are calm, cool and send actual sympathy in a sensitive manner.</p>
                            </li>
                            <li>
                                <p>Just Because: There are moments when you just don't have a reason. Send <a href="https://flowersmart.ae/">fresh flowers near me</a> to make someone's day better.</p>
                            </li>
                        </ol>
                        <h2>Why is Flowers Mart Your Go-To for Your Special Moments?</h2>
                        <p>
                            Flowers Mart is a flower shop near me more than anything else. We are your top florist business partner in the UAE with a vow to transform moments into memories through flowers magic. These are the
                            reasons why thousands of our satisfied customers trust us:
                        </p>
                        <h3>1. Flowers Specialty Only</h3>
                        <p>
                            Whereas giving websites that deal with a list of gift categories are specialists in the broad sense of the word, Flowers Mart is a flower specialist in the real sense of the word. We specialize in nothing but premium
                            fresh flowers so that every bouquet is made with love and craftsmanship.
                        </p>
                        <h3>2. Quick and Dependable Delivery</h3>
                        <p>
                            Whatever flower arrangement Dubai, Sharjah, or Al Ain you need, timely delivery of your flower gift is guaranteed by our logistics. Our package of different delivery options of same-day, next-day, and fixed-time delivery
                            makes us never keep your emotions waiting.
                        </p>
                        <h3>3. Handmade Flower Arrangements by Flower Artists</h3>
                        <p>
                            Each flower arrangement at Flowers Mart is a piece of artwork lovingly created by skilled florists who understand the importance of detail. Each petal elegantly placed in its perfect spot, your arrangement is not
                            flowers, but a work of love in the heart.
                        </p>
                        <h3>4. Seasonal Selections</h3>
                        <p>
                            We begin our bouquet with the latest, stylish flowers uae that represent each season. As the seasons burst in tulips during spring, summer bursts in lilies, or wedding seasons burst in
                            peonies, the finest of the finest is always included in every bouquet.
                        </p>
                        <h3>5. Great Local Coverage</h3>
                        <p>
                            We are pleased to serve all of the UAE. If you are seeking a flower shop in Ajman, <a href="https://flowersmart.ae/flower-delivery-abu-dhabi">flower shop Abu Dhabi,</a> or <a href="https://flowersmart.ae/flower-delivery-sharjah">flower shop Sharjah</a>, Flowers Mart is your neighborhood trusted florist that
                            delivers throughout all Emirates.
                        </p>
                        <h3>6. Easy and Safe Online Shopping</h3>
                        <p>Our simple-to-navigate website makes order flowers online simple. With secure payment facilities and easy-to-use design, sending a pleasant surprise couldn't be simpler.</p>
                        <h3>7. Great Reviews and Trusted Service</h3>
                        <p>
                            With incredible word of mouth from a thousand individuals, Flowers Mart built a reputation as good and reliable. When you search for <a href="https://flowersmart.ae/">floristeria near me</a>, you will discover nice things about us from
                            individuals that have faith in us with their special occasions.
                        </p>
                        <h2>How to Keep Flowers Longer Fresh Tips?</h2>
                        <p>Once you have received your flowers, extend flowers' shelf life with easy steps:</p>
                        <ul>
                            <li>
                                <p>Cut Stems: Cut stems at 45 degrees to allow for easy water absorption</p>
                            </li>
                            <li>
                                <p>Alternate Water Frequently: Change water in every 2 - 3 days to avoid bacterial growth</p>
                            </li>
                            <li>
                                <p>Avoid Heat: Avoid heat or sunlight from your flowers</p>
                            </li>
                        </ul>
                        <h2>Include Flowers Delivery from Flowers Mart To Make Your Special Day More Special</h2>
                        <p>
                            From sweet surprises and warm regrets to celebratory felicitations and sympathetic condolences, Flowers Mart is here to put your emotions into words in the most stunning manner. We encapsulate all emotions in carefully
                            crafted flowers, at your fingertip and doorstop UAE. For online flower delivery or a trustworthy <a href="https://flowersmart.ae/">flower shop</a> in Abu Dhabi or Sharjah, place your trust in Flowers Mart to bring your emotions to life petal
                            by petal.
                        </p>
                        <p>Every bouquet of flowers at Flowers Mart is not only flowers, it's love, appreciation, and passion. Mark life's moments with style and sophistication only with Flowers Mart, your UAE online flower shop.</p>
                    </div>
                    </div>
                </div>
        
                <!-- ✅ Toggle button placed outside of wrapper -->
                <button id="toggle-btn" class="theme-btn mt-3">Read more</button>
            </div>
        </div>


        
         <!-- faq area -->
        <div class="faq-area pt-50 pb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <span class="site-title-tagline">FAQ's</span>
                            <h2 class="site-title">Frequently Asked <span>Question</span></h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-12 col-sm-12 col-md-10 col-lg-10 mx-auto">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span><i class="far fa-question"></i></span> Do you provide same-day flower delivery in Dubai?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we offer same-day and 50-minute flower delivery services.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <span><i class="far fa-question"></i></span> Do you provide wedding bouquets for ordering?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we provide customized wedding bouquets for your special day.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        <span><i class="far fa-question"></i></span> Which flowers do I have options for for urgent orders?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        You can opt for roses, lilies, and others for urgent flower delivery.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                        <span><i class="far fa-question"></i></span> Is Flower Mart available in all UAE cities?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse"
                                    aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, Flowers Mart is available for delivery across UAE.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive" aria-expanded="false"
                                        aria-controls="collapseFive">
                                        <span><i class="far fa-question"></i></span> Can I send birthday flowers with a message?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse"
                                    aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Sure! Include your note in any birthday flowers order.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSix" aria-expanded="false"
                                        aria-controls="collapseSix">
                                        <span><i class="far fa-question"></i></span> Are there flowers for corporate or personal events?
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse"
                                    aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        Yes, we have elegant flowers for event decoration and gifting.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- faq area end -->

    </main>
@endsection   

@push('script')

    
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const contentWrapper = document.getElementById("content-wrapper");
    const fullContent = document.getElementById("full-content");
    const toggleBtn = document.getElementById("toggle-btn");

    let isExpanded = false;

    // Get line height and calculate initial collapsed height (6 lines)
    function getLineHeight(element) {
      const temp = document.createElement("div");
      temp.style.visibility = "hidden";
      temp.style.position = "absolute";
      temp.style.height = "auto";
      temp.style.lineHeight = getComputedStyle(element).lineHeight;
      temp.textContent = "A";
      document.body.appendChild(temp);
      const lineHeight = temp.offsetHeight;
      document.body.removeChild(temp);
      return lineHeight;
    }

    const lineHeight = getLineHeight(fullContent);
    const maxLines = 4;
    const collapsedHeight = lineHeight * maxLines;

    // Set initial height
    contentWrapper.style.height = collapsedHeight + "px";

    toggleBtn.addEventListener("click", function () {
      if (!isExpanded) {
        const fullHeight = fullContent.scrollHeight;
        contentWrapper.style.height = fullHeight + "px";
        toggleBtn.textContent = "Read less";
      } else {
        contentWrapper.style.height = collapsedHeight + "px";
        toggleBtn.textContent = "Read more";
      }
      isExpanded = !isExpanded;
    });

    // Optional: Recalculate height on window resize
    window.addEventListener("resize", () => {
      if (!isExpanded) {
        contentWrapper.style.height = collapsedHeight + "px";
      } else {
        contentWrapper.style.height = fullContent.scrollHeight + "px";
      }
    });
  });
</script>

@endpush