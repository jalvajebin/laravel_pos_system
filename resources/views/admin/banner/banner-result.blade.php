@if ($banners)
    @foreach ($banners as $key => $banner)
        <tr>
            <td style="text-align: left;">{{ $key + 1 }}</td>

            <td style="text-align: left;">

                <a href="{{ $banner->banner->url ?? '' }}" target="_blank"><img
                        @if ($banner->banner) src="{{ $banner->banner->getUrl('preview') }}" @else src="{{ asset('admin/images/no-image.png') }}" @endif
                        height="30px" width="50px"></a>
            </td>

            @can('App-Banner-modify')
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input status" type="checkbox" role="switch" value="{{ $banner->id }}"
                            @if ($banner->status == 1) checked @endif>
                    </div>
                </td>
            @endcan
            <td>
                <span style="color: rgb(41 144 69);">{{ ucwords($banner->created_by) }}</span>
            </td>
            <td>
                <span style="color: rgb(18, 44, 163);">{{ ucwords($banner->updated_by) }}</span>
            </td>
            @if (auth()->user()->can('App-Banner-modify') || auth()->user()->can('App-Banner-delete'))
                <td>
                    <ul class="list-unstyled hstack gap-1 mb-0">
                        @can('App-Banner-modify')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit">
                                <a href="#" class="btn btn-sm btn-soft-info editIcon"
                                    onclick="editBanner({{ $banner->id }})"><i class="mdi mdi-pencil-outline"></i></a>
                            </li>
                        @endcan
                        @can('App-Banner-delete')
                            <li data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Delete">
                                <a href="#" class="btn btn-sm btn-soft-danger deleteIcon"
                                    onclick="deleteBanner({{ $banner->id }})"><i class="mdi mdi-delete-outline"></i></a>
                            </li>
                        @endcan

                    </ul>
                </td>
            @endcan
    </tr>
@endforeach
@else
<tr>
    <td colspan="10">There are no Banner.</td>
</tr>
@endif
