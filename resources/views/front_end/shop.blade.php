@extends('front_end.template.layout')

@section('content')
@php
    $seo=$data;
@endphp
<main class="main">
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-bg" style="background: url('{{ asset('front_end/assets/img/breadcrumb/breadcrumb.webp') }}') no-repeat center center / cover;">
        </div>
        <div class="container">
            <h4 class="breadcrumb-title">{{ $itemName }}</h4>
            @if(!empty($data->short_description))
                    <p class="breadcrumb-subtitle">
                        {{ $data->short_description }}
                    </p>
                @endif
            <ul class="breadcrumb-menu">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li class="active">{{ $itemName }}</li>
            </ul>
        </div>
    </div>


    <div class="shop-area pt-50 pb-30">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="shop-sidebar">
                        <div class="shop-widget">
                            <h4 class="shop-widget-title">Search</h4>
                            <input type="text" id="searchInput" class="form-control" placeholder="Search">
                        </div>

                        <div class="shop-widget">
                            <h4 class="shop-widget-title">{{ $type == 'occasion' ? 'Fresh Flowers' : 'Occasions' }}</h4>
                            <ul class="shop-category-list">
                                @foreach($sidebarItems as $cat)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input filter-category" type="checkbox" value="{{ $cat->id }}" id="cat{{ $cat->id }}">
                                        <label class="form-check-label" for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                          <div class="shop-widget">
                            <h4 class="shop-widget-title">Category</h4>
                            <ul class="shop-category-list">
                                @foreach ($categories as $category)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input filter-category" type="checkbox" id="cat{{ $category->id }}" {{$catId==$category->id?'checked':''}} value="{{ $category->id }}">
                                        <label class="form-check-label" for="cat{{ $category->id }}">
                                            {{ $category->name }} <span>({{ $category->products()->where('product_status', 1)->where('deleted',0)->count() ?? 0 }})</span>
                                        </label>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                           <div class="shop-widget">
                                <h4 class="shop-widget-title">Price Range</h4>
                                <div class="price-range-box">
                                    <div class="price-range-input">
                                        <input type="text" id="price-amount" readonly>
                                    </div>
                                    <div class="price-range"></div>
                                </div>
                            </div>

                        <div class="shop-widget">
                            <h4 class="shop-widget-title">Ratings</h4>
                            <ul class="shop-checkbox-list rating">
                                @for ($rate = 5; $rate >= 1; $rate--)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input filter-rating" type="checkbox" id="rate{{ $rate }}" value="{{ $rate }}">
                                        <label class="form-check-label" for="rate{{ $rate }}">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $rate)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="fal fa-star"></i>
                                                @endif
                                            @endfor
                                        </label>
                                    </div>
                                </li>
                                @endfor
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="col-lg-9">
                    <div id="product-list"></div>
                    <div id="pagination-links" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
         @if(isset($seo->page_description) && trim($seo->page_description) !== '')
    <section class="page-description py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="content">
                        {!! $seo->page_description !!} {{-- Render saved HTML --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
</main>
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
@push('script')
<script>
let minPrice = {{ $minPrice }};
let maxPrice = {{ $maxPrice }};
let type = "{{ $type }}";
let itemId = "{{ $itemId }}";
 function reInitateSlider(){
        // $(".price-range").slider({
        //     range: true,
        //     min: minPrice,
        //     max: maxPrice,
        //     values: [minPrice, maxPrice],
        //     slide: function (event, ui) {
        //         $("#price-amount").val("AED " + ui.values[0] + " - AED " + ui.values[1]);
        //     },
        //     change: function (event, ui) {
        //         minPrice = ui.values[0];
        //         maxPrice = ui.values[1];
        //         loadFilteredProducts();
        //     }
        // });
        // Initialize slider
        $(".price-range").slider({
            range: true,
            min: minPrice,
            max: maxPrice,
            values: [minPrice, maxPrice],
            slide: function(event, ui) {
                $("#price-amount").val("AED " + ui.values[0] + " - AED " + ui.values[1]);
            },
            change: function(event, ui) {
                minPrice = ui.values[0];
                maxPrice = ui.values[1];
                loadFilteredProducts();
            }
        });
        
        // Mobile touch support
        if ('ontouchstart' in window) {
            $('.ui-slider-handle').on('touchstart', function(e) {
                e.preventDefault();
                $(this).trigger('mousedown');
            });
            
            $(document).on('touchmove', function(e) {
                e.preventDefault();
            });
        }
    }
    function updateSliderMinMax(minPrice, maxPrice) {
        if (isNaN(minPrice) || isNaN(maxPrice) || minPrice >= maxPrice) return;
        const $slider = $(".price-range");

        // Unbind change event temporarily
        $slider.off("slidechange");
    
        // Update min, max, and values
        $slider.slider("option", "min", minPrice);
        $slider.slider("option", "max", maxPrice);
        $slider.slider("values", [minPrice, maxPrice]);
        // Update display
        $("#price-amount").val("AED " + minPrice + " - AED " + maxPrice);
    
        // Rebind the change event after update
        $slider.on("slidechange", function (event, ui) {
            minPrice = ui.values[0];
            maxPrice = ui.values[1];
            loadFilteredProducts();
        });
    }

    function updateSliderMinMaxOld(newMin, newMax) {

            // Avoid invalid updates
            if (isNaN(newMin) || isNaN(newMax) || newMin >= newMax) return;
        
            // Update slider's min and max
            $(".price-range").slider("option", "min", newMin);
            $(".price-range").slider("option", "max", newMax);
        
            // Get current selected values
            let currentValues = $(".price-range").slider("values");
        
            // Adjust if current values are out of bounds
            let newLow = Math.max(currentValues[0], newMin);
            let newHigh = Math.min(currentValues[1], newMax);
        
            // Ensure low ≤ high
            if (newLow > newHigh) {
                newLow = newMin;
                newHigh = newMax;
            }
        
            $(".price-range").slider("values", [newLow, newHigh]);
            $("#price-amount").val("AED " + newLow + " - AED " + newHigh);
            
            console.log("AED " + newLow + " - AED " + newHigh);
        
            minPrice = newLow;
            maxPrice = newHigh;
            
           
        }

function loadFilteredProducts(page = 1) {
    
    let categories = $('.filter-category:checked').map(function(){ return $(this).val(); }).get();
      let ratings = [];
    $('.filter-rating:checked').each(function () {
        ratings.push($(this).val());
    });
    let search = $('#searchInput').val();
    $.ajax({
        url: "{{ route('product.filter3') }}",
        data: { type, item_id: itemId, categories, search, page, min: minPrice, max: maxPrice, ratings:ratings },
        success: function(res){
            $('#product-list').html(res.html);
            $('#pagination-links').html(res.pagination);
        }
    });
}

$(document).ready(function(){
    $('.filter-category').on('change', loadFilteredProducts);
      

          $('.filter-rating').on('change', function () {
            loadFilteredProducts();
        });

         $('.filter-category').on('change', function () {
            maxPrice=null;
            minPrice=null;
            loadFilteredProducts();
        });
    $('#searchInput').on('keyup', loadFilteredProducts);
    $(document).on('click', '#pagination-links a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadFilteredProducts(page);
    });
     reInitateSlider();
    loadFilteredProducts();
});
</script>
@endpush
