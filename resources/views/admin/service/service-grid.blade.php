@if ($servicesGrid)

@foreach ($servicesGrid as $key => $service)
<div class="col-lg-6">
    <div class="card">
        <div class="row no-gutters align-items h-100">
            <div class="col-md-4 service_image">
                <img class="card-img img-fluid" src="@if ($service->Country) {{ $service->service_images->getUrl('preview') }} @else {{ asset('admin/images/noimage.png') }} @endif" alt="Card image">
            </div>
            <div class="col-md-8 h-100">
                <div class="service-list-bx">
                    <div class="service-list-top">
                        <div class="service-list-img">
                            <span class="avatar-title">
                                <img class="rounded-circle" src="@if(isset($service->Country->FlagImages)) {{ $service->Country->FlagImages->getUrl() }} @elseif (isset($service->Country->image_url)) {{ $service->Country->image_url }} @else {{ asset('assets/images/flags/emty.png') }} @endif" alt="" height="45" width="45">
                            </span>
                        </div>
                        <div class="service-list-hd">
                            <h5 class="text-truncate font-size-15">
                                <a href="javascript: void(0);" class="text-dark">
                                    {{$service->service_name}}
                                </a>
                            </h5>
                            <li class="list-inline-item me-3">
                                <a href="" class="text-muted">
                                    <i class="bx bx-phone-call align-middle text-muted me-1"></i>
                                    {{$service->service_phone}}
                                </a>
                            </li>
                            <li class="list-inline-item me-3">
                                <a href=" " class="text-muted">
                                    <i class="bx bx-envelope xt-muted me-1"></i>
                                    {{$service->service_email}}
                                </a>
                            </li>
                        </div>
                    </div>
                    <div class="service-list-content border-top">
                        <p>
                            {!!$service->service_description!!}
                        </p>
                        <ul class="list-inline">
                            <li class="list-inline-item me-3">

                                <i class="bx bx-comment-dots align-middle text-muted me-1"></i>
                                {{ $service->location }}
                            </li>
                        </ul>
                        <div class="serv-list-btm">
                            <p class="text-muted mb-0">Services Add Date : {{$service->created_at->format('d/m/Y')}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<div class="row pagination-div">
    <div class="col-12">
        <div class="costum-pagination">
            {!! $servicesGrid->links() !!}
        </div>
    </div>
</div>

@endif