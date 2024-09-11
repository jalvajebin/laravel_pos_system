@if ($admission)
    @foreach ($admission as $key => $value)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>
                @if ($value->user)
                    <a href="{{route('customer.view',$value->user->id)}}">{{ $value->user->name }}</a>
                @endif
            </td>
            <td>
                @if ($value->course)
                    {{ $value->course->name }}
                @endif
            </td>
            <td>
                @if ($value->course)
                    {{ $value->course->university->name }}
                @endif
            </td>
            <!-- <td><span class="badge bg-success">{{ $value->status }}</span></ </td> -->
            @can('course-application-modify')
                <td>
                    <select class="form-select status" id="status{{ $value->id }}"
                        @if ($value->status == 1) style="background-color: #41ac85; color: #fff;width: 200px;"
                        @elseif($value->status == 2) style="background-color: #526bbe; color: #fff;width: 200px;"
                        @elseif($value->status == 3) style="background-color: #3a868a; color: #fff;width: 200px;"
                        @elseif($value->status == 4) style="background-color: #c465cf; color: #fff;width: 200px;"
                        @elseif($value->status == 5) style="background-color: #3d6ac3; color: #fff;width: 200px;"
                        @elseif($value->status == 6) style="background-color: #6c5c0b; color: #fff;width: 200px;"
                        @elseif($value->status == 7) style="background-color: #1f6d51; color: #fff;width: 200px;" @endif
                        data-id="{{ $value->id }}" aria-label="Default select example">
                        <option @if ($value->status == 1) selected @endif value="1">Application Processed
                        </option>
                        <option @if ($value->status == 2) selected @endif value="2">Offer Letter Initiated
                        </option>
                        <option @if ($value->status == 3) selected @endif value="3">Mock Interview Completed
                        </option>
                        <option @if ($value->status == 4) selected @endif value="4">Interview Conducted
                        </option>
                        <option @if ($value->status == 5) selected @endif value="5">University Confirmation
                        </option>
                        <option @if ($value->status == 6) selected @endif value="6">Visa Processed
                        </option>
                        <option @if ($value->status == 7) selected @endif value="7">Successful Journey
                        </option>
                    </select>
                </td>
            @endcan
            <td>
                @if ($value->user)
                    {{ $value->user->phone }}
                @endif
            </td>
            <td>
                @if ($value->getUpdateUser)
                     <span style="color: rgb(18, 44, 163);" class="user{{ $value->id }}">{{ ucwords($value->getUpdateUser->name) }}
                    </span>
                @endif
            </td>
            <td>
                <ul class="list-unstyled hstack gap-1 mb-0">
                    <li class="viewDetail" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-id="{{ $value->id }}" aria-label="View">
                        <button class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></button>
                    </li>
                </ul>
            </td>
            <!-- <td>
    <div class="btn-group">
      <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
        Action
      </button>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="#">Action</a>
        <a class="dropdown-item" href="#">Another action</a>
        <a class="dropdown-item" href="#">Something else here</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="#">Separated link</a>
      </div>
    </div>
  </td> -->
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="10">There are no service.</td>
    </tr>
@endif
