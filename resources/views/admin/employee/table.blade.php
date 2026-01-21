<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th>#</th>

            <th>{{ trans('labels.image') }}</th>

            <th>{{ trans('labels.role') }}</th>

            <th>{{ trans('labels.name') }}</th>

            <th>{{ trans('labels.email') }}</th>

            <th>{{ trans('labels.mobile') }}</th>

            <th>{{ trans('labels.status') }}</th>

            <th>{{ trans('labels.created_date') }}</th>

            <th>{{ trans('labels.updated_date') }}</th>

            <th>{{ trans('labels.action') }}</th>


        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @foreach ($getemployee as $employee)
            <tr class="fs-7">

                <td>@php

                    echo $i++;

                @endphp</td>

                <td><img src="{{ helper::image_path($employee->profile_image) }}" height="50" width="50"
                        alt=""></td>

                <td>{{ @helper::role($employee->role_id)->role }}</td>

                <td>{{ $employee->name }}</td>

                <td>{{ $employee->email }}</td>

                <td>{{ $employee->mobile }}</td>

                <td>

                    @if ($employee->is_available == '1')
                        <a tooltip="{{ trans('labels.active') }}"
                            class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_employees', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="javascript::void(0)"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $employee->id }}','2','{{ URL::to('admin/employees/status') }}')" @endif><i
                                class="fa-regular fa-check"></i>

                        </a>
                    @else
                        <a tooltip="{{ trans('labels.inactive') }}"
                            class="btn btn-sm btn-danger square{{ Auth::user()->type == 4 ? (helper::check_access('role_employees', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="javascript::void(0)"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else  onclick="StatusUpdate('{{ $employee->id }}','1','{{ URL::to('admin/employees/status') }}')" @endif><i
                                class="fa-regular fa-xmark "></i>

                        </a>
                    @endif

                </td>

                <td>{{ helper::date_format($employee->created_at) }}<br>
                    {{ helper::date_time_format($employee->created_at) }}
                </td>

                <td>{{ helper::date_format($employee->updated_at) }}<br>
                    {{ helper::date_time_format($employee->updated_at) }}
                </td>

                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ URL::to('admin/employees/edit-' . $employee->id) }}"
                            tooltip="{{ trans('labels.edit') }}"
                            class="btn btn-sm  btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_employees', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}">
                            <i class="fa-regular fa-pen-to-square"></i>

                        </a>

                        <a href="javascript:void(0)" tooltip="{{ trans('labels.delete') }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else
          onclick="Delete('{{ $employee->id }}','{{ URL::to('admin/employees/delete') }}')" @endif
                            class="btn btn-sm  btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_employees', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}">

                            <i class="fa-regular fa-trash"></i></a>
                    </div>

                </td>

            </tr>
        @endforeach
    </tbody>
</table>
