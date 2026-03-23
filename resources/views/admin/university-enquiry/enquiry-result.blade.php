@if ($university)
    @foreach ($university as $key => $value)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>
                @if ($value->user)
                    {{ $value->user->name }}
                @endif
            </td>
            <td>
                @if ($value->University)
                    {{ $value->University->name }}
                @endif
            </td>
            <td>
                @if ($value->user)
                    {{ $value->user->phone }}
                @endif
            </td>
            <td>
                @if ($value->time_from)
                    {{ $value->time_from }} To {{ $value->time_to }}
                @endif
            </td>
            <td>{{ $value->language }}</td>
            @can('university-management-modify')
                <td>
                    <select class="form-select status" id="status{{ $value->id }}"
                        @if ($value->status == 1) style="background-color: #41ac85; color: #fff;width: 150px;"
      @elseif($value->status == 2) style="background-color: #a13636; color: #fff;width: 150px;" @endif
                        data-id="{{ $value->id }}" aria-label="Default select example">
                        <option @if ($value->status == 1) selected @endif value="1">Requested</option>
                        <option @if ($value->status == 2) selected @endif value="2">Completed</option>
                    </select>
                </td>
            @endcan
            <td>
                @if ($value->getUpdateUser)
                    <span style="color: rgb(18, 44, 163);" class="user{{ $value->id }}">{{ ucwords($value->getUpdateUser->name) }}
                    </span>
                @endif
            </td>
            <td style="text-align: left;">{{ $value->created_at }}</td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="10">There are no service.</td>
    </tr>
@endif
