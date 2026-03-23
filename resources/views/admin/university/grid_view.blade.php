<div class="tab-pane" id="grid1" role="tabpanel">
    <div class="row g-3 univsty-list-div">
        @php
        $i = 1;
        @endphp
        @foreach ($universities as $university)
        <div class="col-xl-4 col-sm-6 university-item{{ $i }} grid_items">
            <div class="card">
                <div class="card-body">
                    <div class="universty-bx">
                        <div class="avatar-md">
                            <span class="avatar-title rounded-circle bg-light" style="overflow: hidden;">
                                <img src="{{ $university->logo->url ?? ""  }}" alt="" style="width: 100%;height: 100%;">
                            </span>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h5 class="text-truncate font-size-15"><a href="javascript: void(0);" class="text-dark">
                                    {{ $university->name }}</a></h5>
                            <p class="text-muted">{{ $university->countryName($university->country_id) ?? ""}}</p>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-soft-primary" type="button" id="dropdownMenuButton13" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton13">
                                <li><a class="dropdown-item" href="#" onclick="editUniverstity({{ $university->id }})">Edit
                                        University</a>
                                </li>
                                <li><a class="dropdown-item" href="#" onclick="deleteUniversity({{ $university->id }} ,'.university-item{{ $i }}')">Delete</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
                <div class="px-4 py-3 border-top">
                    <ul class="list-inline mb-0">
                        {{-- <li class="list-inline-item me-3">
                            <i class="bx bx-star"></i>(4.8/5)
                        </li> --}}
                        <li class="list-inline-item me-3">
                            <i class="bx bx-book-open me-1"></i> {{ $university->courses_count ?? 0 }} Courses
                        </li>
                        <li class="list-inline-item me-3">
                            <i class="bx bx-building me-1"></i> {{ $university->stream }}
                        </li>
                        <li class="list-inline-item me-3">
                            <i class="bx bx-map me-1"></i> {{ $university->location }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @php
        $i++;
        @endphp
        @endforeach
        @if ($universities->isEmpty())
        <div class="col-xl-12 col-lg-12 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('assets/images/Empty.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="row pagination-div">
        <div class="col-12">
            <div class="costum-pagination">
                {{ $universities->links() }}
            </div>
        </div>
    </div>
</div>
