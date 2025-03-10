@if ($course)
    @foreach ($course as $key => $value)
        <tr>
            <th scope="row">{{ $key + 1 }}</th>
            <!-- <td>Themesbrand</td>
    <td>California</td> -->
            <td><img src="@if ($value->courseimages) {{ $value->courseimages->getUrl('thumb') }} @else {{ asset('images/flags/emty.png') }} @endif"
                    height="30px" width="50px"></td>
            <td>
                {{ $value->name }}
                @if ($value->is_popular == '1')
                    <span class="popular-star" style="color: #0082c7;">
                        <i class="bx bx-star"></i>
                        Popular
                    </span>
                @endif
            </td>
            <td>
                @if ($value->university)
                    {{ $value->university->name }}
                @endif
            </td>
            <td>
                @if ($value->country)
                    {{ $value->country->country_name }}
                @endif
            </td>
            <!-- <td>{{ $value->stream }} / {{ $value->duration }} Years</td>
    <td>
        @if ($value->type == 1)
<span class="badge badge-soft-danger">Part Time</span>
@elseif($value->type == 2)
<span class="badge badge-soft-success">Full Time</span>
@endif
    </td> -->
            <td>
                @if ($value->country)
                    {{ $value->country->currency }} {{ $value->total_fee }}
                @endif
            </td>
            @can('course-management-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input course-status" type="checkbox" role="switch"
                            value="{{ $value->id }}" @if ($value->status == 1) checked @endif>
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
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="course/course-edit/{{ $value->id }}" class="btn btn-sm btn-soft-info"><i
                                        class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan
                        @can('course-management-delete')
                            <li class="delete_course" data-bs-toggle="tooltip" data-bs-placement="top"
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
