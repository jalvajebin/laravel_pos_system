<?php

namespace App\Traits;

use App\Helpers\Helper;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

trait ApiResponseHelper
{
    private function apiResponse(array $data, int $code = 200): JsonResponse
    {
        return response()->json($data, $code);
    }

    public function respondSuccess($contents, $message = null, $is_data = true): JsonResponse
    {
        $data = ['success' => true, 'data' => $contents];

        if (isset($message)) {
            $data += [
                'message' => $message
            ];
        }


        if ($is_data) {
            $data['data'] = $contents;
        } else {
            $data = array_merge($data, $contents);
        }

        return $this->apiResponse($data);
    }

    public function respondError($message, $code = null, $content = [], $error_code = ''): JsonResponse
    {
        $data =  (strtolower($message) == "unauthorized") ? ['success' => false, 'message' => $message, 'data' => $content] : ['success' => false, 'message' => $message, 'data' => $content];
        if ($error_code != '') {
            $data['errorCode'] = $error_code; //added error code for custom handling of error in frontend.
        }
        return $this->apiResponse(
            $data,
            $code ?? 422
        );
    }

    public function paginate($items, $perPage = 50, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator(array_values($items->forPage($page, $perPage)->toArray()), $items->count(), $perPage, $page, $options);
    }


    public function activity($data)
    {
        Activity::create([
            'title' => $data['title'],
            'note' => $data['note'],
            'status' => $data['status'],
            'type' => $data['type'],
        ]);
    }
}
