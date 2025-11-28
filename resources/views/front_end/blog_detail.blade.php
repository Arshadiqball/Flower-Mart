@extends('front_end.template.layout')
@section('content')
@php
    $seo=$blog;
@endphp
          <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h1 class="breadcrumb-title">{{$blog->name}}</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="{{url('/')}}"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->


        <!-- blog single area -->
        <div class="blog-single-area pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                              @php
                                [$toc, $blog->description] = generateTOC($blog->description);
                                @endphp
                                <div class="h-100">
                                    <div class="position-sticky">
                                        <div class="card table-of-contents-card ">
                                            <h2 class="fs-4 card-header mb-0">Table of contents</h3>
                                            <div class="card-body">
                                                <div class="table-of-contents">
                                                    
                                                    {!! $toc !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                    </div>
                    <div class="col-lg-8 mx-auto">
                        <div class="blog-single-wrap">
                            <div class="blog-single-content">
                                <div class="blog-thumb-img">
                                    <img src="{{$blog->blog_image}}" class="img-fluid"  alt="{{ $blog->image_alt ?? $blog->name}}">
                                </div>
                                <div class="blog-info">
                                    <div class="blog-meta">
                                        {{-- <div class="blog-meta-left">
                                            <ul>
                                                <li><i class="far fa-user"></i><a href="#">Jean R Gunter</a></li>
                                                <li><i class="far fa-comments"></i>3.2k Comments</li>
												<li><i class="far fa-thumbs-up"></i>1.4k Like</li>
                                            </ul>
                                        </div> --}}
                                        {{-- <div class="blog-meta-right">
                                             <a href="#" class="share-link"><i class="far fa-share-alt"></i>Share</a>
                                        </div> --}}
                                    </div>
                                    <div class="blog-details">
                                        <!--<h3 class="blog-details-title mb-20">{{$blog->name}}</h3>-->
                                       
                                 
                                {!!$blog->description!!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- blog single area end --> 

    </main>
@endsection 
@push('script')

    
<script>
function smoothSctoll() {
		$(' a').on('click', function (event) {
			var target = $(this.getAttribute('href'));
			if (target.length) {
				event.preventDefault();
				$('html, body').stop().animate({
					scrollTop: target.offset().top - 120
				}, 1000);
			}
		});
	}
	smoothSctoll();


	const sections = document.querySelectorAll(".blog-details > h2, .blog-details > h3");
	const navLinks = document.querySelectorAll(".table-of-contents li a");

	function onScroll() {
	let currentSection = "";
	sections.forEach((section) => {
		const sectionTop = section.offsetTop - 150; // adjust based on sticky height
		if (window.scrollY >= sectionTop) {
		currentSection = section.getAttribute("id");
		}
	});

	navLinks.forEach((link) => {
		link.classList.remove("active");
		if (link.getAttribute("href") === "#" + currentSection) {
		link.classList.add("active");
		}
	});
	}

	window.addEventListener("scroll", onScroll);
</script>

@endpush