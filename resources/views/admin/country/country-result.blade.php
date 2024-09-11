@if ($countries->count() > 0)
    @foreach ($countries as $key => $country)
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">

                    <div class="favorite-icon">
                        <a href="javascript:void(0)"><i class="uil uil-heart-alt fs-18"></i></a>
                    </div>

                    <div class="tog_but">
                        <h5 class="cntry-pic">
                            <img class="rounded-circle" src="@if ($country->FlagImages) {{ $country->FlagImages->getUrl() }} @elseif($country->image_url != null) {{ $country->image_url }} @else {{ asset('assets/images/flags/emty.png') }} @endif"
                                alt="" height="45" width="45">
                            <a href="" class="text-dark">{{ $country->country_name }}</a>
                            {{-- <small class="text-muted fw-normal">(4.8/5)</small> --}}
                            
                        </h5>
                        @can('country-management-modify')
                            <div class="form-check form-switch form-switch-md pt-2 mb-3" dir="ltr">
                                <input class="form-check-input status" type="checkbox" id="SwitchCheckSizemd"
                                    value="{{$country->id }}" @if ($country->status == 1) checked @endif>
                                <label class="form-check-label" for="SwitchCheckSizemd">ON</label>
                            </div>
                        @endcan
                    </div>

                    <div class=" pt-3">
                        @if ($country->is_popular == '1')
                            <span class="popular-star" style="color: #0082c7;">
                                <i class="bx bx-star"></i>
                                Popular
                            </span>
                        @endif
                    </div>

                    <ul class="list-inline pt-1 mb-0">
                        <li class="list-inline-item">
                            <p class="text-muted fs-14 mb-1">Country Code : {{ $country->country_code }}</p>
                        </li>
                        <br>
                        <li class="list-inline-item">
                            <p class="text-muted fs-14 mb-0"><i class="uil uil-wallet"></i> Currency:
                                {{ $country->currency }}
                            </p>
                        </li><br>
                        <li class="list-inline-item">
                            <p class="text-muted fs-14 mb-1">Created_by: @if ($country->getCreateUser)
                                    <span
                                        style="color: rgb(41 144 69);">{{ ucwords($country->getCreateUser->name) }}</span>
                                @endif
                            </p>
                        </li><br>
                        <li class="list-inline-item">
                            <p class="text-muted fs-14 mb-1">Updated_by:

                                @if ($country->getUpdateUser)
                                    <span style="color: rgb(18, 44, 163);">{{ ucwords($country->getUpdateUser->name) }}
                                    </span>
                                @endif

                            </p>

                        </li>
                    </ul>
                    
                    <div class="mt-3 hstack gap-2">
                        <span class="badge rounded-1 badge-soft-success">University (@if ($country->universityCount)
                                {{ $country->universityCount->count() }}
                            @endif)</span>
                        <span class="badge rounded-1 badge-soft-warning">Course (@if ($country->courceCount)
                                {{ $country->courceCount->count() }}
                            @endif)</span>
                        <span class="badge rounded-1 badge-soft-info">Service (@if ($country->serviceCount)
                                {{ $country->serviceCount->count() }}
                            @endif)</span>
                    </div>
                    <div class="mt-4 hstack gap-2">
                        {{-- <a href="country_details.html" class="btn btn-soft-success w-100">View
                            Country</a> --}}
                        @can('country-management-delete')
                            <button class="btn btn-soft-danger w-100 deleteIcon" data-id="{{ $country->id }}"><i
                                    class="mdi mdi-delete-outline"></i>Delete</button>
                        @endcan
                        @can('country-management-modify')
                            <a href="{{ url('country/edit_country_details/' . $country->id) }}"
                                class="btn btn-soft-primary w-100">Edit </a>
                        @endcan
                    </div>
                    
                </div>
            </div>
        </div>
    @endforeach

    <div class="row pagination-div">
        <div class="col-12">
            <div class="costum-pagination">
                {!! $countries->links() !!}
            </div>
        </div>
    </div>
@else
    No Data
@endif

