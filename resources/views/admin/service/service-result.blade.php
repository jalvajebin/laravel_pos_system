@if ($services)

    @foreach ($services as $key => $service)
        <tr>
            <td style="text-align:left;">{{ $key + 1 }}</td>
            <td>{{ $service->service_name }} </td>
            <!-- <td> -->
                {{-- @if ($service->Country)
                    {{ $service->Country->country_name }}
                @endif --}}
            <!-- </td> -->
            <td>{{ $service->service_email }} </td>
            <td><a href="@if ($service->service_images) {{ $service->service_images->getUrl('preview') }} @else {{ asset('admin/images/noimage.png') }} @endif"
                    class="lightbox" target="_blank">
                    <img height="25px"
                        @if ($service->service_images) src="{{ $service->service_images->getUrl('thumb') }}" @else src="{{ asset('admin/images/noimage.png') }}" @endif></a>
            </td>
            </td>

            <!-- <td>
           <div class="custom-control custom-switch">
             <input type="checkbox" class="custom-control-input status-change-service"  value="{{ $service->id }}" @if ($service->status == 1) checked @endif id="serviceStatus{{ $service->id }}">
                 <label class="custom-control-label" for="serviceStatus{{ $service->id }}"></label>
            </div>
       </td> -->
            <!-- <td><span class="badge bg-success">
@if ($service->status == 1)
Active
@else
Inactive
@endif
</span></ </td> -->
            @can('service-management-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input statusChange-service" type="checkbox" role="switch"
                            value="{{ $service->id }}" @if ($service->status == 1) checked @endif>
                    </div>
                </td>
            @endcan

            <td>
                @if ($service->getCreateUser)
                    <span style="color: rgb(41 144 69);">{{ ucwords($service->getCreateUser->name) }}</span>
                
                @endif
            </td>
            <td>
                @if ($service->updated_by)
                    @if ($service->getUpdateUser)
                        <span style="color: rgb(18, 44, 163);">{{ ucwords($service->getUpdateUser->name) }}
                        </span>
                    @else
                        <span style="color: red;">The User Does Not Exist</span>
                    @endif
                @else
                @endif


            </td>
            @if (auth()->user()->can('service-management-modify') || auth()->user()->can('service-management-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('service-management-modify')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="{{ url('service/edit/' . $service->id) }}" class="btn btn-sm btn-soft-info"><i
                                        class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan
                        @can('service-management-delete')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                <a href="#" data-bs-toggle="modal"
                                    class="btn btn-sm btn-soft-danger delete-Modal-service"
                                    data-id="{{ $service->id }}"><i class="mdi mdi-delete-outline"></i></a>
                            </li>
                        @endcan
                    </ul>
                </td>
            @endcan
    </tr>
@endforeach
@else
<tr>
    <td colspan="10">There are no service.</td>
</tr>
@endif
