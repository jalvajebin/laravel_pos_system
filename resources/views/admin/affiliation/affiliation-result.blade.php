@if ($affiliations)

    @foreach ($affiliations as $key => $affiliation)
        <tr>
            <td style="text-align: left;">{{ $key + 1 }}</td>
            <td>{{ $affiliation->name }} </td>
            @can('university-management-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input status" type="checkbox" role="switch" value="{{ $affiliation->id }}"
                            @if ($affiliation->status == 1) checked @endif>
                    </div>
                </td>
            @endcan
            <td>
                @if ($affiliation->getCreateUser)
                    <span style="color: rgb(41 144 69);">{{ ucwords($affiliation->getCreateUser->name) }}</span>
                @else
                    <span style="color: red;">The User Does Not Exist</span>
                @endif
            </td>
            <td>
                @if ($affiliation->updated_by)
                    @if ($affiliation->getUpdateUser)
                        <span style="color: rgb(18, 44, 163);">{{ ucwords($affiliation->getUpdateUser->name) }}
                        </span>
                    @else
                        <span style="color: red;">The User Does Not Exist</span>
                    @endif
                @else
                @endif


            </td>
            @if (auth()->user()->can('university-management-modify') || auth()->user()->can('university-management-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('university-management-modify')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="#" class="btn btn-sm btn-soft-info editIcon"
                                    data-id="{{ $affiliation->id }}"><i class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan

                        @can('university-management-delete')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                                    data-id="{{ $affiliation->id }}"><i class="mdi mdi-delete-outline"></i></a>
                            </li>
                        @endcan
                    </ul>
                </td>
            @endif
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="10">There are no Data.</td>
    </tr>
@endif
