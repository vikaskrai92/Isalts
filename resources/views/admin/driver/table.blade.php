<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th></th>
            <th>#</th>
            <th>{{ trans('labels.name') }}</th>
            <th>{{ trans('labels.email') }}</th>
            <th>{{ trans('labels.mobile') }}</th>
            <th>{{ trans('labels.status') }}</th>
            <th>{{ trans('labels.created_date') }}</th>
            <th>{{ trans('labels.updated_date') }}</th>
            <th>{{ trans('labels.action') }}</th>
        </tr>
    </thead>
    <tbody id="tabledetails" data-url="{{ url('admin/driver/reorder_driver') }}">
        @php $i = 1; @endphp
        @foreach ($getdriverlist as $driver)
            <tr id="dataid{{ $driver->id }}" class="row1" data-id="{{ $driver->id }}">
                <td><a tooltip="{{ trans('labels.move') }}"><i class="fa-light fa-up-down-left-right mx-2"></i></a></td>
                <td>@php echo $i++; @endphp</td>
                <td> {{ $driver->name }} </td>
                <td> {{ $driver->email }} </td>
                <td> {{ $driver->mobile }} </td>
                <td>
                    @if ($driver->is_available == 1)
                        <a tooltip="{{ trans('labels.active') }}"
                            class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_drivers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $driver->id }}','2','{{ URL::to('admin/driver/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-check"></i></a>
                    @else
                        <a tooltip="{{ trans('labels.inactive') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_drivers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $driver->id }}','1','{{ URL::to('admin/driver/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-xmark"></i></a>
                    @endif
                </td>
                <td>{{ helper::date_format($driver->created_at) }}<br>
                    {{ helper::date_time_format($driver->created_at) }}

                </td>
                <td>{{ helper::date_format($driver->updated_at) }}<br>
                    {{ helper::date_time_format($driver->updated_at) }}
                </td>
                <td>
                    <div class="d-flex flex-wrap gap-1">

                        <a tooltip="{{ trans('labels.edit') }}"
                            class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_drivers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="{{ URL::to('admin/driver-' . $driver->id) }}"><i class="fa fa-pen-to-square"></i></a>
                        <a tooltip="{{ trans('labels.view') }}" class="btn btn-sm btn-dark square "
                            href="{{ URL::to('admin/driver/details-' . $driver->id) }}"><i class="fa-solid fa-eye"></i></a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
