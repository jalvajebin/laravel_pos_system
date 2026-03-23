@if ($currencies)

@foreach ($currencies as $key => $currency)
<tr>
    <td style="text-align: left;">{{ $key + 1 }}</td>
    <td>{{ $currency->currency_name }} </td>
    <td>{{ $currency->currency_code }}</td>
    <td>{{ $currency->currency_symbol }}</td>
    @can('currency-edit')
    <td>
        <div class="form-check form-switch">
            <input class="form-check-input status" type="checkbox" role="switch" value="{{ $currency->id }}"
                @if ($currency->status == 1) checked @endif>
        </div>
    </td>
    @endcan
    <td>
        @if ($currency->created_at)
        <span style="color: rgb(41 144 69);">{{ \Carbon\Carbon::parse($currency->created_at)->format('M d, Y') }}</span>
        @endif
    </td>
    <td>
        @if ($currency->updated_at)
        <span style="color: rgb(18, 44, 163);">{{ \Carbon\Carbon::parse($currency->updated_at)->format('M d, Y') }}</span>
        @endif
    </td>
    @if (auth()->user()->can('currency-edit') || auth()->user()->can('currency-delete'))
    <td>
        <ul class="list-unstyled hstack gap-1 mb-0">
            @can('currency-edit')
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                <a href="#" class="btn btn-sm btn-soft-info editIcon" data-id="{{ $currency->id }}"><i
                        class="mdi mdi-pencil-outline"></i></a>
            </li>
            @endcan
            @can('currency-edit')
            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                    data-id="{{ $currency->id }}"><i class="mdi mdi-delete-outline"></i></a>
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