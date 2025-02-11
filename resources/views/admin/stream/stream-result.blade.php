@if ($stream)
    @foreach ($stream as $key => $value)
        <tr>
            <th scope="row">{{ $key + 1 }}</th>
            <td>{{ $value->name }}</td>
            @can('course-management-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input status" type="checkbox" role="switch" value="{{ $value->id }}"
                            @if ($value->status == 1) checked @endif>
                    </div>
                </td>
            @endcan
            <td>
                @if ($value->getCreateUser)
                    <span style="color: rgb(41 144 69);">{{ ucwords($value->getCreateUser->name) }}</span>
                @else
                    <span style="color: red;">The User Does Not Exist</span>
                @endif
            </td>
            <td>
                @if ($value->updated_by)
                    @if ($value->getUpdateUser)
                        <span style="color: rgb(18, 44, 163);">{{ ucwords($value->getUpdateUser->name) }}
                        </span>
                    @else
                        <span style="color: red;">The User Does Not Exist</span>
                    @endif
                @else
                @endif
            </td>
            @if (auth()->user()->can('course-management-modify') || auth()->user()->can('course-management-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('course-management-modify')
                            <li class="editStream" data-bs-toggle="tooltip" data-bs-placement="top"
                                data-id="{{ $value->id }}" aria-label="Edit">
                                <button data-bs-toggle="modal" class="btn btn-sm btn-soft-info"><i
                                        class="mdi mdi-pencil-outline"></i></button>
                            </li>
                        @endcan
                        @can('course-management-delete')
                            <li class="deleteStream" data-bs-toggle="tooltip" data-bs-placement="top"
                                data-id="{{ $value->id }}" aria-label="Delete">
                                <button data-bs-toggle="modal" class="btn btn-sm btn-soft-danger"><i
                                        class="mdi mdi-delete-outline"></i></button>
                            </li>
                        @endcan
                    </ul>
                </td>
            @endcan
    </tr>
@endforeach
@else
<tr>
    <td colspan="10">There are no data.</td>
</tr>
@endif
