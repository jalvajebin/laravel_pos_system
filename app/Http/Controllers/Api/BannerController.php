<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\ApiResponseHelper;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use ApiResponseHelper;
    public function getBanner()
    {
        $banner = Banner::select(
            [
                'id', 'title'
            ]
        )->where("status", 1)->get();
        $banner->map(function ($data) {
            $data->banner_image = $data->banner->url ?? "";
        });

        $banner->makeHidden(['media', 'banner']);
        return $this->respondSuccess($banner);
    }
}
