@if ($services)

    @foreach ($services as $key => $service)
        <tr>
            <td style="text-align: left;">{{ $key + 1 }}</td>
            <td>
                @if ($service->User)
                    {{ $service->User->name }}
                @endif
            </td>
            <td style="text-align: left;">
                @if ($service->User->phone)
                    {{ $service->User->phone }}
                @endif
            </td>
            <td>
                @if ($service->Country)
                    {{ $service->Country->country_name }}
                @endif
            </td>
            <td>
                @if ($service->Service)
                    {{ $service->Service->service_name }}
                @endif
            </td>
            @can('service-application-modify')
                <td>
                    <select class="form-select status" id="status{{ $service->id }}"
                        @if ($service->status == 1) style="background-color: #41ac85; color: #fff;width: 150px;"
                         @elseif($service->status == 2) style="background-color: #a13636; color: #fff;width: 150px;" @endif
                        data-id="{{ $service->id }}" aria-label="Default select example">
                        <option @if ($service->status == 1) selected @endif value="1">Requested</option>
                        <option @if ($service->status == 2) selected @endif value="2">Completed</option>
                    </select>
                </td>
            @endcan
           
            <td>
              @if ($service->getUpdateUser)
                  <span style="color: rgb(18, 44, 163);" class="user{{ $service->id }}">{{ ucwords($service->getUpdateUser->name) }}</span>
              
              @endif
          </td>
            <td style="text-align: left;">{{ $service->created_at }}</td>
            <td>
                <ul class="list-unstyled hstack gap-1 mb-0">
                    <li class="viewDetail" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-id="{{ $service->id }}" aria-label="View">
                        <button class="btn btn-sm btn-soft-primary"><i class="mdi mdi-eye-outline"></i></button>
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
