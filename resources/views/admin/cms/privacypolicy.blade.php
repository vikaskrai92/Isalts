@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 box-shadow">
                    <div class="card-body">
                        <div id="privacy-policy-three" class="privacy-policy">
                            <form action="{{ URL::to('admin/privacypolicy/update') }}" method="post">
                                @csrf
                                <textarea class="form-control" id="ckeditor" name="privacypolicy">{{ @$getprivacypolicy->privacypolicy_content }}</textarea>
                                @error('privacypolicy')
                                    <span class="text-danger">{{ $message }}</span><br>
                                @enderror
                                <div class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{URL::to('admin/home')}}" class="btn btn-danger px-4">{{trans('labels.cancel')}}</a>
                                    <button class="btn btn-primary px-4 my-2 {{ Auth::user()->type == 4 ? (helper::check_access('role_cms_pages', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}" @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.12.1/ckeditor.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('ckeditor');
    </script>
@endsection
