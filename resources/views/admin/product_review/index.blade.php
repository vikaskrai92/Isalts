@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="form-group mb-3">
                    <label class="col-form-label" for="item_name">{{ trans('labels.item_name') }}</label>
                    <select name="item_name" class="form-select bg-white" id="item_name">
                        <option value="" selected>{{ trans('labels.select') }}</option>
                        @foreach (@$getproduct as $product)
                            <option value="{{ @$product->id }}" {{ @$sorter == @$product->id ? 'selected' : '' }}>
                                {{ @$product->item_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="table-responsive" id="table-display">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ trans('labels.item_name') }}</th>
                                        <th>{{ trans('labels.rating') }}</th>
                                        <th>{{ trans('labels.review') }}</th>
                                        <th>{{ trans('labels.status') }}</th>
                                        <th>{{ trans('labels.created_date') }}</th>
                                        <th>{{ trans('labels.updated_date') }}</th>
                                        <th>{{ trans('labels.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($getreview as $reviews)
                                        <tr>
                                            <td>@php echo $i++; @endphp</td>
                                            <td>{{ $reviews->item_info->item_name }}</td>
                                            <td><i class="fa fa-star text-warning"></i>
                                                {{ number_format($reviews->star, 1) }} </td>
                                            <td><small>{{ $reviews->description }}</small></td>
                                            <td>
                                                @if ($reviews->status == 1)
                                                    <a class="btn btn-sm btn-success square hov {{ Auth::user()->type == 4 ? (helper::check_access('role_product_reviews', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                                        tooltip="{{ trans('labels.active') }}"
                                                        @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $reviews->id }}','2','{{ URL::to('admin/product_review/status') }}')" @endif>
                                                        <i class="fa-sharp fa-solid fa-check"></i>
                                                    </a>
                                                @else
                                                    <a class="btn btn-sm btn-danger square hov {{ Auth::user()->type == 4 ? (helper::check_access('role_product_reviews', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                                        tooltip="{{ trans('labels.deactive') }}"
                                                        @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $reviews->id }}','1','{{ URL::to('admin/product_review/status') }}')" @endif>
                                                        <i class="fa-sharp fa-solid fa-xmark"></i>
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                {{ helper::date_format($reviews->created_at) }} <br>
                                                {{ helper::date_time_format($reviews->created_at) }}
                                            </td>
                                            <td>
                                                {{ helper::date_format($reviews->updated_at) }} <br>
                                                {{ helper::date_time_format($reviews->updated_at) }}
                                            </td>
                                            <td>
                                                <a class="btn btn-sm btn-danger square hov {{ Auth::user()->type == 4 ? (helper::check_access('role_product_reviews', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}"
                                                    tooltip="{{ trans('labels.delete') }}"
                                                    @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="DeleteData('{{ $reviews->id }}','{{ URL::to('admin/product_review/destroy') }}')" @endif>
                                                    <i class="fa fa-trash"></i>
                                                </a>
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
    </div>
    <form id="filter_review">
        <input type="hidden" name="item_id" id="sorter_item_name" value="{{ @$sorter }}">
    </form>
@endsection
@section('script')
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/reviews.js') }}"></script>
@endsection
