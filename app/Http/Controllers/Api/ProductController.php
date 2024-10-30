<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponseHelper;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    use ApiResponseHelper;

    protected $user_id;
    public function __construct()
    {
        $user = Auth::guard('api')->user();

        if (!isset($user) || empty($user)) {
            throw new HttpResponseException($this->respondError("Unauthorized", 401));
        }

        $this->user_id = $user->id;
    }

    public function getProducts($category_id = null)
    {
        $categoryId = request()->query('category_id') ?? $category_id;
        $perPage = request()->query('per_page', 20);
        $products = Product::with(['unit' => function ($q) {
            $q->select(['id', 'name', 'short_name']);
        }])->select([
            'id',
            'name',
            'price',
            'stock',
            'status',
            'offer_price',
            'created_at',
            'description',
            'unit_id'
        ])->when($categoryId, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })->where("status", 1)->where(function ($query) {
            $query->where('name', 'like', '%' . request()->search . '%');
            $query->orWhere('description', 'like', '%' . request()->search . '%');
        });
        $products = $products->paginate($perPage);

        $products->getCollection()->transform(function ($data) {
            $data->image = $data->product_image->url;
            $data->created_at = (new Carbon($data->created_at))->format("Y-m-d H:i:s");
            return $data;
        });
        $products->makeHidden(['product_image', 'media']);
        return $this->respondSuccess($products);
    }
}
