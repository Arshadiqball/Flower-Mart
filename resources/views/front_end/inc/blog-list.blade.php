@foreach($blogs as $blog)
    <div class="col-md-6 col-lg-4">
        <div class="blog-item wow fadeInUp" data-wow-delay=".25s">
            <div class="blog-item-img">
                <img src="{{ $blog->blog_image ?? asset('front_end/assets/images/placeholder/blog-placeholder.webp') }}"  
                     alt="{{ $blog->image_alt ?? $blog->name }}">
                <span class="blog-date">
                    <i class="far fa-calendar-alt"></i> 
                    {{ $blog->created_at ? $blog->created_at->format('d M, Y') : '' }}
                </span>
            </div>
            <div class="blog-item-info">
                <h4 class="blog-title mt-2 mb-1">
                    <a href="{{ route('blog-detail',['slug'=>$blog->slug]) }}">
                        {{ $blog->name }}
                    </a>
                </h4>
                <p class="mb-0">
                    {{ Str::limit(strip_tags($blog->description), 120) }}
                </p>
                <a class="theme-btn" href="{{ route('blog-detail',['slug'=>$blog->slug]) }}">
                    Read More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
@endforeach
