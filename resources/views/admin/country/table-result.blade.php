@if ($countryTable->count() > 0)
    @foreach ($countryTable as $key => $value)
        <tr>
            <th scope="row">{{ $key + 1 }}</th>
            <td><img class="rounded-circle"
                    src="@if ($value->FlagImages) {{ $value->FlagImages->getUrl() }} @elseif($value->image_url != null) {{ $value->image_url }} @else {{ asset('assets/images/flags/emty.png') }} @endif"
                    alt="" height="45" width="45"></td>
            <td>{{ $value->country_name }} &nbsp; @if ($value->is_popular == '1')
                    <span class="popular-star" style="color: #0082c7;">
                        <i class="bx bx-star"></i>
                        Popular
                    </span>
                @endif
            </td>
            <td>{{ $value->country_code }}</td>
            <td>{{ $value->currency }}</td>
            @can('country-management-modify')
                <td>
                    <div class="form-check form-switch toggleBtn">
                        <input class="form-check-input status" type="checkbox" role="switch" value="{{ $value->id }}"
                            @if ($value->status == 1) checked @endif>
                    </div>
                </td>
            @endcan
            <td>
                @if ($value->getCreateUser)
                    <span style="color: rgb(41 144 69);">{{ ucwords($value->getCreateUser->name) }}</span>
                @endif
            </td>
            <td>
                @if ($value->getUpdateUser)
                    <span style="color: rgb(18, 44, 163);">{{ ucwords($value->getUpdateUser->name) }}
                    </span>
                @endif
            </td>
            @if (auth()->user()->can('country-management-modify') || auth()->user()->can('country-management-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('country-management-modify')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="{{ url('country/edit_country_details/' . $value->id) }}"
                                    class="btn btn-sm btn-soft-info"><i class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan


                        @can('country-management-delete')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                                    data-id="{{ $value->id }}"><i class="mdi mdi-delete-outline"></i></a>
                            </li>
                        @endcan

                    </ul>
                </td>
            @endcan

    </tr>
@endforeach
@else
No Data
@endif
