@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.categories') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="fw-bold text-dark" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a>
                        </li>
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active">
                            {{ trans('labels.categories') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="my-5">
        <div class="container">
            <h3 class="fw-bold fs-2 mb-4 truncate-2">{{ trans('labels.featured_categories') }}
            </h3>
            <div class="row mb-3 g-sm-3 g-2">
                @foreach (helper::get_categories() as $categorydata)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 category">
                        <div class="category-wrapper">
                            <div class="category-card">
                                <a href="{{ URL::to('/menu/?category=' . $categorydata->slug) }}">
                                    <div class="cat rounded-circle mx-auto">
                                        <img src="{{ helper::image_path($categorydata->image) }}" class="rounded-circle"
                                            alt="category">
                                    </div>
                                </a>
                            </div>
                            <p class="my-2 text-center line-1">{{ $categorydata->category_name }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
