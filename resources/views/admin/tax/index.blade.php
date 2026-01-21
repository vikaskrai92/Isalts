@extends('admin.theme.default')
@php
    $modules = 'role_tax';
    $role_id = Auth::user()->role_id;
@endphp
@section('content')
    @include('admin.breadcrumb')

    <div class="row mb-3">

        <div class="col-12">
            <div class="card border-0 mb-3 box-shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered py-3 zero-configuration w-100">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>#</th>
                                    <th>{{ trans('labels.name') }}</th>
                                    <th>{{ trans('labels.tax') }}</th>
                                    <th>{{ trans('labels.status') }}</th>
                                    <th>{{ trans('labels.created_date') }}</th>
                                    <th>{{ trans('labels.updated_date') }}</th>
                                    <th>{{ trans('labels.action') }}</th>

                                </tr>
                            </thead>
                            <tbody id="tabledetails" data-url="{{ url('admin/tax/reorder_tax') }}">
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($gettax as $tax)
                                    <tr class="fs-7 row1" id="dataid{{ $tax->id }}" data-id="{{ $tax->id }}">
                                        <td><a tooltip="{{ trans('labels.move') }}"><i
                                                    class="fa-light fa-up-down-left-right mx-2"></i></a></td>
                                        <td>@php
                                            echo $i++;
                                        @endphp </td>
                                        <td>{{ $tax->name }}</td>

                                        <td>
                                            @if ($tax->type == 1)
                                                {{ helper::currency_format($tax->tax) }}
                                            @else
                                                {{ $tax->tax }}%
                                            @endif
                                        </td>
                                        <td>
                                            @if ($tax->is_available == '1')
                                                <a @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $tax->id }}','2','{{ URL::to('admin/tax/change_status') }}')" @endif
                                                    class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_tax', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                                    tooltip="{{ trans('labels.active') }}"><i class="fas fa-check"></i></a>
                                            @else
                                                <a @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $tax->id }}','1','{{ URL::to('admin/tax/change_status') }}')" @endif
                                                    class="btn btn-sm btn-danger square{{ Auth::user()->type == 4 ? (helper::check_access('role_tax', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                                    tooltip="{{ trans('labels.inactive') }}"><i
                                                        class="fas fa-close"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ helper::date_format($tax->created_at) }}<br>
                                            {{ helper::date_time_format($tax->created_at) }}

                                        </td>
                                        <td>{{ helper::date_format($tax->updated_at) }}<br>
                                            {{ helper::date_time_format($tax->updated_at) }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">

                                                <a href="{{ URL::to('admin/tax/edit-' . $tax->id) }}"
                                                    class="btn btn-sm  btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_tax', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                                    tooltip="{{ trans('labels.edit') }}"> <i
                                                        class="fa-regular fa-pen-to-square"></i></a>
                                                <a @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="Delete('{{ $tax->id }}','{{ URL::to('admin/tax/delete') }}')" @endif
                                                    class="btn btn-sm  btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_tax', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}"
                                                    tooltip="{{ trans('labels.delete') }}"> <i
                                                        class="fa-regular fa-trash"></i></a>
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
