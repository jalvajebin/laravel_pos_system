@if ($expensecategories)

@foreach ($expensecategories as $key => $expensecategory)
<tr>
    <td style="text-align: left;">{{ $key + 1 }}</td>
    <td><b>{{ $expensecategory->espense_category_name }}</b></td>
    <td>
        <div class="form-check form-switch">
            <input class="form-check-input status" type="checkbox" role="switch" value="{{ $expensecategory->id }}"
                @if ($expensecategory->status == 1) checked @endif>
        </div>
    </td>
    <td>
        @if ($expensecategory->created_at)
        <span style="color: rgb(41 144 69);">{{ \Carbon\Carbon::parse($expensecategory->created_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        @if ($expensecategory->updated_at)
        <span style="color: rgb(18, 44, 163);">{{ \Carbon\Carbon::parse($expensecategory->updated_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        <ul class="list-unstyled hstack gap-1 mb-0">
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                <a href="#" class="btn btn-sm btn-soft-info editIcon" data-id="{{ $expensecategory->id }}"><i
                        class="mdi mdi-pencil-outline"></i></a>
            </li>
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                    data-id="{{ $expensecategory->id }}"><i class="mdi mdi-delete-outline"></i></a>
            </li>
        </ul>
    </td>
</tr>
@endforeach
@else
<tr>
    <td colspan="10">There are no service.</td>
</tr>
@endif