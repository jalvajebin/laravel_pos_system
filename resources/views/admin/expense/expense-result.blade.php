@if ($expenses)

@foreach ($expenses as $key => $expense)
<tr>
    <td style="text-align: left;">{{ $key + 1 }}</td>
    <td><b>{{ $expense->title }}</b></td>
    <td>{{$application->Currency->currency_symbol}} <b>{{ $expense->amount }}</b></td>
    <td>{{$expense->Warehouse->warehouse_name}}</td>
    <td>
        <div class="form-check form-switch">
            <input class="form-check-input status" type="checkbox" role="switch" value="{{ $expense->id }}"
                @if ($expense->status == 1) checked @endif>
        </div>
    </td>
    <td>
        @if ($expense->created_at)
        <span style="color: rgb(41 144 69);">{{ \Carbon\Carbon::parse($expense->created_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        @if ($expense->updated_at)
        <span style="color: rgb(18, 44, 163);">{{ \Carbon\Carbon::parse($expense->updated_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        <ul class="list-unstyled hstack gap-1 mb-0">
            <li class="viewDetail" data-bs-toggle="tooltip" data-bs-placement="top"
                data-id="{{ $expense->id }}" aria-label="View">
                <button class="btn btn-sm btn-soft-success"><i class="mdi mdi-eye-outline"></i></button>
            </li>
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                <a href="#" class="btn btn-sm btn-soft-info editIcon" data-id="{{ $expense->id }}"><i
                        class="mdi mdi-pencil-outline"></i></a>
            </li>
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                    data-id="{{ $expense->id }}"><i class="mdi mdi-delete-outline"></i></a>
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