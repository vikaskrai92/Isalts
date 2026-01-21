@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    @php
        $module = 'role_choose_us';
    @endphp
    <div class="row mt-3">
        <div class="col-12">
            <form action="{{ URL::to('admin/choose_us/savecontent') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card border-0 mb-3 p-3 box-shadow">
                    <div class="row">
                        <div class="col-md-6 mb-lg-0">
                            <div class="form-group">
                                <label class="form-label">{{ trans('labels.title') }}<span class="text-danger"> *
                                    </span></label>
                                <input type="text"
                                    class="form-control {{ session()->get('direction') == 2 ? 'input-group-rtl' : '' }}"
                                    name="title" placeholder="{{ trans('labels.title') }}"
                                    value="{{ $content->why_choose_title }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-lg-0">
                            <div class="form-group">
                                <label class="form-label">{{ trans('labels.subtitle') }}<span class="text-danger"> *
                                    </span></label>
                                <input type="text"
                                    class="form-control {{ session()->get('direction') == 2 ? 'input-group-rtl' : '' }}"
                                    name="subtitle" placeholder="{{ trans('labels.subtitle') }}"
                                    value="{{ $content->why_choose_subtitle }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-lg-0">
                            <div class="form-group">
                                <label class="form-label">{{ trans('labels.image') }}<span class="text-danger"> *
                                    </span></label>
                                <input type="file" class="form-control" name="image">
                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <img src="{{ helper::image_path($content->why_choose_image) }}" class="img-fluid rounded hw-70"
                                alt="">
                        </div>
                        <div class="col-md-6 mb-lg-0">
                            <div class="form-group">
                                <label class="form-label">{{ trans('labels.description') }}<span class="text-danger"> *
                                    </span></label>
                                <textarea name="description" class="form-control" rows="5" placeholder="{{ trans('labels.description') }}"
                                    required>{{ $content->why_choose_description }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                            <button type="submit"
                                class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_choose_us', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}">{{ trans('labels.save') }}</button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card border-0 mb-3 box-shadow">
                <div class="{{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                    <a href="{{ URL::to(request()->url() . '/add') }}"
                        class="btn btn-primary px-4 mx-3 mt-3 {{ Auth::user()->type == 4 ? (helper::check_access('role_choose_us', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}">
                        <i class="fa-regular fa-plus mx-1"></i>{{ trans('labels.add_new') }}</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered py-3 zero-configuration w-100 dataTable no-footer">
                            <thead>
                                <tr class="fw-500">
                                    <td></td>
                                    <td>#</td>
                                    <td>{{ trans('labels.image') }}</td>
                                    <td>{{ trans('labels.title') }}</td>
                                    <td>{{ trans('labels.subtitle') }}</td>
                                    <td>{{ trans('labels.created_date') }}</td>
                                    <td>{{ trans('labels.updated_date') }}</td>
                                    <td>{{ trans('labels.action') }}</td>
                                </tr>
                            </thead>
                            <tbody id="tabledetails" data-url="{{ url('admin/choose_us/reorder_choose_us') }}">
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($allworkcontent as $content)
                                    <tr class="fs-7 row1" id="dataid{{ $content->id }}" data-id="{{ $content->id }}">
                                        <td><a tooltip="{{ trans('labels.move') }}"><i
                                                    class="fa-light fa-up-down-left-right mx-2"></i></a></td>
                                        <td>@php
                                            echo $i++;
                                        @endphp</td>
                                        <td><img src="{{ helper::image_path($content->image) }}"
                                                class="img-fluid rounded h-50px object-fit-cover" alt=""></td>
                                        <td>{{ $content->title }}</td>
                                        <td>{{ $content->subtitle }}</td>
                                        <td>{{ helper::date_format($content->created_at) }}<br>
                                            {{ helper::date_time_format($content->created_at) }}
                                        </td>
                                        <td>{{ helper::date_format($content->updated_at) }}<br>
                                            {{ helper::date_time_format($content->updated_at) }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                <a href="{{ URL::to('/admin/choose_us/edit-' . $content->id) }}"
                                                    tooltip="{{ trans('labels.edit') }}"
                                                    class="btn btn-sm  btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_choose_us', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}">
                                                    <i class="fa-regular fa-pen-to-square"></i></a>
                                                <a href="javascript:void(0)" tooltip="{{ trans('labels.delete') }}"
                                                    @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="Delete('{{ $content->id }}','{{ URL::to('admin/choose_us/delete') }}')" @endif
                                                    class="btn btn-sm  btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_choose_us', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}">
                                                    <i class="fa-regular fa-trash"></i></a>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/category.js') }}"></script>
@endsection
