<div class="row">
    <div class="col-lg-12">
        <div class="d-flex">
            <h4 class="card-title mb-4 flex-grow-1">Most Apply Courses & Services</h4>
            {{-- <div>
                <a href="#" class="btn btn-primary btn-sm">View All <i class="bx bx-right-arrow-alt"></i></a>
            </div> --}}
        </div>
    </div><!--end col-->

    @foreach ($mostCommon as $common)
        <div class="col-lg-2">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        @if (isset($common->country))
                            <img src="{{ $common->country['flag'] }}" alt=""
                                class="rounded-circle avatar-sm flg_img">
                            <a href="#" class="text-body">
                                <h5 class="mt-4 mb-2 font-size-15">{{ $common->country['name'] ?? '' }}</h5>
                            </a>
                        @endif
                        <p class="mb-0 text-muted">{{ $common->name ?? '' }}</p>
                    </div>

                    <div class="d-flex flex-wrap">
                        <p class="mb-0 flex-grow-1 text-muted"><i
                                class="bx bx-map text-body"></i>{{ $common->location }}</p>
                        <p class="mb-0 text-muted"><b>{{ $common->total }}</b> Apply</p>
                    </div>
                </div>
            </div><!--end card-->
        </div><!--end col-->
    @endforeach
</div><!--end row-->
