<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th>#</th>
            <th>{{ trans('labels.name') }}</th>
            <th>{{ trans('labels.email') }}</th>
            <th>{{ trans('labels.mobile') }}</th>
            <th>{{ trans('labels.referral_code') }}</th>
            <th>{{ trans('labels.login_with') }}</th>
            <th>{{ trans('labels.otp_status') }}</th>
            <th>{{ trans('labels.status') }}</th>
            <th>{{ trans('labels.created_date') }}</th>
            <th>{{ trans('labels.updated_date') }}</th>
            <th>{{ trans('labels.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @foreach ($getusers as $users)
            <tr>
                <td>@php echo $i++; @endphp</td>
                <td> {{ $users->name }} </td>
                <td> {{ $users->email }} </td>
                <td> {{ $users->mobile }} </td>
                <td> {{ $users->referral_code }} </td>
                <td>
                    @if ($users->login_type == 'facebook')
                        {{ trans('labels.facebook') }}
                    @elseif($users->login_type == 'google')
                        {{ trans('labels.google') }}
                    @else
                        {{ trans('labels.email') }}
                    @endif
                </td>
                <td>{{ $users->is_verified == '1' ? trans('labels.verified') : trans('labels.unverified') }}</td>
                <td>
                    @if ($users->is_available == 1)
                        <a tooltip="{{ trans('labels.active') }}"
                            class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_customers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $users->id }}','2','{{ URL::to('admin/users/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-check"></i></a>
                    @else
                        <a tooltip="{{ trans('labels.inactive') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_customers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $users->id }}','1','{{ URL::to('admin/users/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-xmark"></i></a>
                    @endif
                </td>
                <td>{{ helper::date_format($users->created_at) }}<br>
                    {{ helper::date_time_format($users->created_at) }}

                </td>
                <td>{{ helper::date_format($users->updated_at) }}<br>
                    {{ helper::date_time_format($users->updated_at) }}
                </td>

                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a tooltip="{{ trans('labels.edit') }}"
                            class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_customers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            tooltip="{{ trans('labels.edit') }}"
                            href="{{ URL::to('admin/users/edit-' . $users->id) }}">
                            <i class="fa fa-pen-to-square"></i></a>

                        <a class="btn btn-sm btn-dark square {{ Auth::user()->type == 4 ? (helper::check_access('role_customers', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            tooltip="{{ trans('labels.view') }}" href="{{ URL::to('admin/users-' . $users->id) }}}">
                            <i class="fa fa-eye"></i></a>

                        <a href="javascript:void(0)" tooltip="{{ trans('labels.delete') }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="statusupdate('{{ URL::to('admin/users/delete-' . $users->id) }}')" @endif
                            class="btn btn-sm  btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_customers', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}">
                            <i class="fa-regular fa-trash"></i></a>
                    </div>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>
