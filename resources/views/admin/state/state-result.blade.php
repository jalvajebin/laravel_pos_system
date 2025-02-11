@if ($states)

    @foreach ($states as $key => $state)
        <tr>
            <td style="text-align: left;">{{ $key + 1 }}</td>
            <td>{{ $state->state_name }} </td>
            <td>
                @if ($state->Country)
                    {{ $state->Country->country_name }}
                @endif
            </td>

            @can('country-management-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input status" type="checkbox" role="switch" value="{{ $state->id }}"
                            @if ($state->status == 1) checked @endif>
                    </div>
                </td>
            @endcan
            <td>
                @if ($state->getCreateUser)
                    <span style="color: rgb(41 144 69);">{{ ucwords($state->getCreateUser->name) }}</span>
                @endif
            </td>
            <td>

                @if ($state->getUpdateUser)
                    <span style="color: rgb(18, 44, 163);">{{ ucwords($state->getUpdateUser->name) }}
                    </span>
                @endif



            </td>
            @if (auth()->user()->can('country-management-modify') || auth()->user()->can('country-management-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('country-management-modify')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="#" class="btn btn-sm btn-soft-info editIcon" data-id="{{ $state->id }}"><i
                                        class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan


                        @can('country-management-delete')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                                    data-id="{{ $state->id }}"><i class="mdi mdi-delete-outline"></i></a>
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
