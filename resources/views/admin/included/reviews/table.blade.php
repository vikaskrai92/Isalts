<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th></th>
            <th>#</th>
            <th>{{ trans('labels.image') }}</th>
            <th>{{ trans('labels.name') }}</th>
            <th>{{ trans('labels.position') }}</th>
            <th>{{ trans('labels.description') }}</th>
            <th>{{ trans('labels.ratting') }}</th>
            <th>{{ trans('labels.created_date') }}</th>
            <th>{{ trans('labels.updated_date') }}</th>
            <th>{{ trans('labels.action') }}</th>
        </tr>
    </thead>
    <tbody id="tabledetails" data-url="{{ url('admin/reviews/reorder_testimonials') }}">
        @php $i = 1; @endphp
        @foreach ($getreview as $testimonial)
            <tr class="fs-7 row1" id="dataid{{ $testimonial->id }}" data-id="{{ $testimonial->id }}">
                <td><a tooltip="{{ trans('labels.move') }}"><i class="fa-light fa-up-down-left-right mx-2"></i></a></td>
                <td>@php echo $i++; @endphp</td>
                <td><img src="{{ helper::image_path($testimonial->image) }}"
                        class="img-fluid rounded h-50px object-fit-cover" alt=""></td>
                <td>{{ $testimonial->name }}</td>
                <td>{{ $testimonial->position }}</td>
                <td>{{ $testimonial->description }}</td>
                <td>{{ $testimonial->star }}</td>

                <td>{{ helper::date_format($testimonial->created_at) }}<br>
                    {{ helper::date_time_format($testimonial->created_at) }}

                </td>
                <td>{{ helper::date_format($testimonial->updated_at) }}<br>
                    {{ helper::date_time_format($testimonial->updated_at) }}
                </td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a tooltip="{{ trans('labels.edit') }}"
                            class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_testimonials', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="{{ URL::to('admin/reviews/edit-' . $testimonial->id) }}"> <i
                                class="fa-regular fa-pen-to-square"></i></a>
                        <a tooltip="{{ trans('labels.delete') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_testimonials', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="DeleteData('{{ $testimonial->id }}','{{ URL::to('admin/reviews/destroy') }}')" @endif><i
                                class="fa fa-trash"></i></a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
