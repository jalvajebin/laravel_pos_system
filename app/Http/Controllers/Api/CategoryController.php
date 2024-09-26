<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponseHelper;
use Carbon\Carbon;

class CategoryController extends Controller
{
    use ApiResponseHelper;

    public function getCategory()
    {
        $perPage = request()->query('per_page', 20);
        $categories = Category::select([
            'id',
            'name',
            'created_at',
            'description'
        ])->where("status", 1)->where(function ($query) {
            $query->where('name', 'like', '%' . request()->search . '%');
            $query->orWhere('description', 'like', '%' . request()->search . '%');
        });
        $categories = $categories->paginate($perPage);

        $categories->getCollection()->transform(function ($data) {
            $data->created_at = (new Carbon($data->created_at))->format("Y-m-d H:i:s");
            return $data;
        });
        return $this->respondSuccess($categories);
    }
}
