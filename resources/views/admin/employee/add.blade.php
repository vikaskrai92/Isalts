@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row mb-3 justify-content-center">
            <div class="col-lg-12">
                <div class="card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/employees/save') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="form-group col-6">
                                        <label for="name" class="form-label">{{ trans('labels.name') }}
                                            <span class="text-danger"> * </span></label>

                                        <input type="text" class="form-control" name="name"
                                            value="{{ old('name') }}" placeholder="{{ trans('labels.name') }}" required>

                                    </div>

                                    <div class="form-group col-6">

                                        <label for="email" class="form-label">{{ trans('labels.email') }}
                                            <span class="text-danger"> * </span></label>

                                        <input type="email" class="form-control" name="email"
                                            value="{{ old('email') }}" placeholder="{{ trans('labels.email') }}" required>

                                    </div>

                                    <div class="form-group col-6">

                                        <label for="mobile" class="form-label">{{ trans('labels.mobile') }}
                                            <span class="text-danger"> * </span></label>

                                        <input type="number" class="form-control" name="mobile"
                                            value="{{ old('mobile') }}" placeholder="{{ trans('labels.mobile') }}" required>

                                    </div>

                                    <div class="form-group col-6">

                                        <label for="password" class="form-label">{{ trans('labels.password') }}<span
                                                class="text-danger"> * </span></label>

                                        <input type="password" class="form-control" name="password"
                                            value="{{ old('password') }}" placeholder="{{ trans('labels.password') }}"
                                            required>

                                    </div>
                                    <div class="form-group col-6">
                                        <label for="role" class="form-label">{{ trans('labels.role') }}<span
                                                class="text-danger"> * </span></label>
                                        <select name="role" class="form-select" id="role" required>
                                            <option value="">{{ trans('labels.select') }}</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->role }}</option>
                                            @endforeach
                                        </select>

                                    </div>

                                </div>

                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/employees') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_employees', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}">{{ trans('labels.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
