<table class="table table-striped table-bordered zero-configuration">
    <thead>
        <tr>
            <th></th>
            <th>#</th>
            <th>{{ trans('labels.name') }}</th>
            <th>{{ trans('labels.category') }}</th>
            <th>{{ trans('labels.price') }}</th>
            <th>{{ trans('labels.stock') }}</th>
            <th>{{ trans('labels.featured') }}</th>
            <th>{{ trans('labels.status') }}</th>
            <th>{{ trans('labels.created_date') }}</th>
            <th>{{ trans('labels.updated_date') }}</th>
            <th>{{ trans('labels.action') }}</th>
        </tr>
    </thead>
    <tbody id="tabledetails" data-url="{{ url('admin/item/reorder_item') }}">
        @php $i = 1; @endphp
        @foreach ($getitem as $item)
            <tr class=" row1" data-id="{{ $item->id }}">
                <td><a tooltip="{{ trans('labels.move') }}"><i class="fa-light fa-up-down-left-right mx-2"></i></a></td>
                <td>@php echo $i++; @endphp</td>
                <td>
                    <img @if ($item->item_type == 1) src="{{ helper::image_path('veg.svg') }}" @else src="{{ helper::image_path('nonveg.svg') }}" @endif
                        class="item-type-img" alt=""> {{ $item->item_name }} <br>
                    @if ($item->view_count > 0)
                        <span class="badge bg-success"><i class="fa-solid fa-eye"></i>
                            {{ $item->view_count }}</span>
                    @endif

                </td>
                <td>{{ @$item['category_info']->category_name }}</td>
                <td>
                    @if ($item->has_variation == 1)
                        <span class="badge bg-info">{{ trans('labels.in_variants') }}</span><br>
                    @else
                        {{ helper::currency_format($item->price) }}
                    @endif
                </td>
                <td>
                    @if ($item->has_variation == 1)
                        <span class="badge bg-info">{{ trans('labels.in_variants') }}</span><br>
                        @if (helper::checklowqty($item->id) == 1)
                            <span class="badge bg-warning">{{ trans('labels.low_qty') }}</span>
                        @endif
                    @else
                        @if ($item->stock_management == 1)
                            @if (helper::checklowqty($item->id) == 1)
                                <span class="badge bg-success">{{ trans('labels.in_stock') }}</span><br>
                                <span class="badge bg-warning">{{ trans('labels.low_qty') }}</span>
                            @elseif(helper::checklowqty($item->id) == 2)
                                <span class="badge bg-danger">{{ trans('labels.out_of_stock') }}</span>
                            @elseif(helper::checklowqty($item->id) == 3)
                                -
                            @else
                                <span class="badge bg-success">{{ trans('labels.in_stock') }}</span>
                            @endif
                        @else
                            -
                        @endif
                    @endif

                </td>
                <td>
                    @if ($item->is_featured == 1)
                        <a tooltip="{{ trans('labels.active') }}"
                            class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusFeatured('{{ $item->id }}','2','{{ URL::to('admin/item/featured') }}')" @endif><i
                                class="fa-sharp fa-solid fa-check"></i>
                        </a>
                    @else
                        <a tooltip="{{ trans('labels.inactive') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusFeatured('{{ $item->id }}','1','{{ URL::to('admin/item/featured') }}')" @endif><i
                                class="fa-sharp fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </td>
                <td>
                    @if ($item->item_status == 1)
                        <a tooltip="{{ trans('labels.active') }}"
                            class="btn btn-sm btn-success square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $item->id }}','2','{{ URL::to('admin/item/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-check"></i>
                        </a>
                    @else
                        <a tooltip="{{ trans('labels.inactive') }}"
                            class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="StatusUpdate('{{ $item->id }}','1','{{ URL::to('admin/item/status') }}')" @endif>
                            <i class="fa-sharp fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </td>
                <td>{{ helper::date_format($item->created_at) }}<br>
                    {{ helper::date_time_format($item->created_at) }}

                </td>
                <td>{{ helper::date_format($item->updated_at) }}<br>
                    {{ helper::date_time_format($item->updated_at) }}
                </td>
                <td>
                    <div class="d-flex flex-wrap gap-1">

                        <a class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                            href="{{ URL::to('admin/item-' . $item->id) }}" tooltip="{{ trans('labels.edit') }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_items', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}"
                            tooltip="{{ trans('labels.delete') }}"
                            @if (env('Environment') == 'sendbox') onclick="myFunction()" @else onclick="Delete('{{ $item->id }}','{{ URL::to('admin/item/delete') }}')" @endif>
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
