@if ($warehouses)

@foreach ($warehouses as $key => $warehouse)
<tr>
    <td style="text-align: left;">{{ $key + 1 }}</td>
    <td>{{ $warehouse->warehouse_name }} </td>
    <td>
        @if ($warehouse->Country)
        {{ $warehouse->Country->country_name }}
        @endif
    </td>
    <td><a href="mailto:{{ $warehouse->email }}">{{ $warehouse->email }}</ad></td>
    @can('warehouse-edit')
    <td>
        <div class="form-check form-switch">
            <input class="form-check-input status" type="checkbox" role="switch" value="{{ $warehouse->id }}"
                @if ($warehouse->status == 1) checked @endif>
        </div>
    </td>
    @endcan
    <td>
        @if ($warehouse->created_at)
        <span style="color: rgb(41 144 69);">{{ \Carbon\Carbon::parse($warehouse->created_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        @if ($warehouse->updated_at)
        <span style="color: rgb(18, 44, 163);">{{ \Carbon\Carbon::parse($warehouse->updated_at)->format('M d, Y') }}</span>
        @endif
    </td>
    @if (auth()->user()->can('warehouse-edit') || auth()->user()->can('warehouse-delete'))
    <td>
        <ul class="list-unstyled hstack gap-1 mb-0">
            @can('warehouse-edit')
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                <a href="#" class="btn btn-sm btn-soft-info editIcon" data-id="{{ $warehouse->id }}"><i
                        class="mdi mdi-pencil-outline"></i></a>
            </li>
            @endcan
            @can('warehouse-delete')
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                    data-id="{{ $warehouse->id }}"><i class="mdi mdi-delete-outline"></i></a>
            </li>
            @endcan
        </ul>
    </td>
    @endif
</tr>
@endforeach
@else
<tr>
    <td colspan="10">There are no service.</td>
</tr>
@endif