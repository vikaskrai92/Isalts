@extends('admin.theme.default')

@section('content')

    @include('admin.breadcrumb')

    <div class="row mb-3">

        <div class="col-12">

            <div class="card border-0 box-shadow">

                <div class="card-body">

                    <form action="{{ URL::to('/admin/reviews/update-' . $edittestimonial->id) }}" method="POST"

                        enctype="multipart/form-data">

                        @csrf

                        <div class="row g-3">

                            <div class="form-group col-md-6">

                                <label class="form-label">{{ trans('labels.name') }}<span class="text-danger"> *

                                    </span></label>

                                <input type="text" class="form-control" name="name"

                                    value="{{ $edittestimonial->name }}" placeholder="{{ trans('labels.name') }}" required>

                               

                            </div>

                            <div class="form-group col-md-6">

                                <label class="form-label">{{ trans('labels.position') }}<span class="text-danger"> *

                                    </span></label>

                                <input type="text" class="form-control" name="position"

                                    value="{{ $edittestimonial->position }}" placeholder="{{ trans('labels.position') }}"

                                    required>

                               

                            </div>

                            <div class="form-group col-md-6">

                                <label class="form-label">{{ trans('labels.ratting') }}<span class="text-danger"> *

                                    </span></label>

                                <select name="rating" class="form-select">

                                    <option value="1" {{ $edittestimonial->star == 1 ? 'selected' : '' }}>1</option>

                                    <option value="2" {{ $edittestimonial->star == 2 ? 'selected' : '' }}>2</option>

                                    <option value="3" {{ $edittestimonial->star == 3 ? 'selected' : '' }}>3</option>

                                    <option value="4" {{ $edittestimonial->star == 4 ? 'selected' : '' }}>4</option>

                                    <option value="5" {{ $edittestimonial->star == 5 ? 'selected' : '' }}>5</option>

                                </select>

                            </div>

                            <div class="form-group col-md-6">

                                <label class="form-label">{{ trans('labels.image') }} <span class="text-danger">

                                        * </span></label>

                                <input type="file" class="form-control" name="image"

                                    placeholder="{{ trans('labels.image') }}">



                                <img src="{{ helper::image_path($edittestimonial->image) }}"

                                    class="img-fluid rounded h-50px mt-1" alt="">

                            </div>

                            <div class="form-group">

                                <label class="form-label">{{ trans('labels.description') }}<span class="text-danger"> *

                                    </span></label>

                                <textarea class="form-control" name="description" placeholder="{{ trans('labels.description') }}" rows="5"

                                    required>{{ $edittestimonial->description }}</textarea>

                                

                            </div>



                        </div>

                        <div class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">

                            <a href="{{ URL::to('admin/reviews') }}"

                                class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>

                            <button

                                @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif

                                class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_testimonials', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}">{{ trans('labels.save') }}</button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection

