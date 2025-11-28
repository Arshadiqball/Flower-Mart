@extends('front_end.template.layout')
@section('content')
        
    <main class="main">

        <!-- breadcrumb -->
        <div class="site-breadcrumb">
            <div class="site-breadcrumb-bg" style="background: url({{asset('front_end/assets/img/breadcrumb/breadcrumb.webp')}})"></div>
            <div class="container">
                <div class="site-breadcrumb-wrap">
                    <h4 class="breadcrumb-title">Blog</h4>
                    <ul class="breadcrumb-menu">
                        <li><a href="/"><i class="far fa-home"></i> Home</a></li>
                        <li class="active">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->



        <!-- blog area -->
        <div class="blog-area pt-50 pb-40">
            <div class="container">
                <div class="row g-4" id="blog-list">
                    @if($blogs->count() > 0)
                        @include('front_end.inc.blog-list', ['blogs' => $blogs])
                    @else
                        <div class="col-12">
                            <div class="empty-area">
                                <img class="img-empt mb-4" src="{{asset('front_end/assets/images/placeholder/no-article.webp')}}" alt="">
                                <h2 class="title-empt mb-3">📰 No Blogs Here Yet!</h2>
                                <p class="txt-empt">Oops! There are no blog posts to show.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- pagination -->
                <!-- <div class="pagination-area mt-60">
                    {{$blogs->links()}}
                </div> -->
                <div class="pagination-area mt-60">
                    @include('front_end.inc.blog-pagination', ['blogs' => $blogs])
                </div>

                <!-- pagination end -->
            </div>
        </div>
        <!-- blog area end -->

    </main>



            
@endsection 