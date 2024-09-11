@if ($galleries)
    @foreach ($galleries as $key => $gallery)
        <div class="col-xl-2 col-lg-4 col-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-start mb-3">
                        <div class="flex-grow-1">
                            {{-- <button type="button" class="btn btn-light btn-sm like-btn" data-bs-toggle="button"><i
                                    class="bx bx-edit"></i></button> --}}
                        </div>
                        @can('university-management-modify')
                            <div class="flex-grow-0">
                                <div class="form-check form-switch form-switch-md" dir="ltr">
                                    <input class="form-check-input status" type="checkbox" id="SwitchCheckSizemd"
                                        value="{{ $gallery->id }}" @if ($gallery->status == 1) checked @endif>

                                </div>
                            </div>
                        @endcan

                    </div>
                    <div class="text-center">
                        <img src="@if ($gallery->galleryImages) {{ $gallery->galleryImages->getUrl('thumb') }} @endif"
                            alt="" class="Gallery_imgs" width="100%" height="100px">
                        <p class="mt-2 text-muted">University : @if ($gallery->universityList)
                                {{ $gallery->universityList->name }}
                            @endif
                        </p>
                        <p class="mt-2 text-muted">Created By : @if ($gallery->getCreateUser)
                                <span style="color: rgb(41 144 69);">{{ ucwords($gallery->getCreateUser->name) }}</span>
                            @else
                                <span style="color: red;">The User Does Not Exist</span>
                            @endif
                        </p>
                    </div>

                    @can('university-management-delete')
                        <div class="mt-1">
                            <a href="" class="btn btn-soft-danger w-100 deleteIcon"
                                data-id="{{ $gallery->id }}">Delete </a>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    @endforeach

    <div class="row pagination-div">
        <div class="col-12">
            <div class="costum-pagination">
                {!! $galleries->links() !!}
            </div>
        </div>
    </div>

@else
    <h3>No Data</h3>
@endif
