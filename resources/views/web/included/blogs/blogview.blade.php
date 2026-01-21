<div class="col-xl-3 col-lg-4 col-md-6  col-auto d-flex mb-4">
    <div class="card card-hover rounded-4 overflow-hidden">
        <a href="{{ URL::to('/blogs-' . $bloglist->slug) }}"><img src="{{ helper::image_path($bloglist->image) }}"
                class="card-img-top" alt="..."></a>
        <div class="card-body px-3 pb-0">
            <h5 class="card-title fw-bold dark_color"><a href="{{ URL::to('/blogs-' . $bloglist->slug) }}"
                    class="dark_color">{{ $bloglist->title }}</a></h5>
            <p class="fs-7 text-muted m-0">{{ Str::limit($bloglist->description, 80) }}</p>
        </div>

        <div class="card-footer border-0 bg-transparent px-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="col-auto mb-0 blog-date">
                    <span class="text-dark">{{ helper::date_format($bloglist->created_at) }}</span>
                </div>
                <a href="{{ URL::to('/blogs-' . $bloglist->slug) }}"
                    class="text-primary border-0 fs-7 {{ session()->get('direction') == '2' ? 'float-start' : 'float-end' }}">{{ trans('labels.read_more') }}
                    <i class="fa-light fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
