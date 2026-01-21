<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th>#</th>
            <th>{{ trans('labels.name') }}</th>
            <th>{{ trans('labels.designation') }}</th>
            <th>{{ trans('labels.social_links') }}</th>
            <th>{{ trans('labels.created_date') }}</th>
            <th>{{ trans('labels.updated_date') }}</th>
            <th>{{ trans('labels.action') }}</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @foreach ($getteams as $team)
            <tr id="dataid{{ $team->id }}">
                <td>@php echo $i++; @endphp</td>
                <td>{{ $team->title }}</td>
                <td>{{ $team->subtitle }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a class="btn btn-sm btn-primary square" href="{{ $team->fb }}" target="_blank">
                            <i class="fab fa-facebook-square"></i>
                        </a>
                        <a class="btn btn-sm btn-primary square" href="{{ $team->youtube }}" target="_blank">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a class="btn btn-sm btn-primary square" href="{{ $team->insta }}" target="_blank">
                            <i class="fab fa-instagram-square"></i>
                        </a>
                    </div>
                </td>
                <td>{{ helper::date_format($team->created_at) }}<br>
                    {{ helper::date_time_format($team->created_at) }}

                </td>
                <td>{{ helper::date_format($team->updated_at) }}<br>
                    {{ helper::date_time_format($team->updated_at) }}
                </td>

                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a tooltip="{{ trans('labels.edit') }}"
                            class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_our_team', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="{{ URL::to('admin/our-team-' . $team->id) }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a tooltip="{{ trans('labels.delete') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_our_team', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="Delete('{{ $team->id }}','{{ URL::to('admin/our-team/delete') }}')" @endif>
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
