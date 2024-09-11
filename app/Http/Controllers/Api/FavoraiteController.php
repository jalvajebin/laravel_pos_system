<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favoraite;
use Illuminate\Http\Request;

class FavoraiteController extends Controller
{
    public function whishlistCreate(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'type_id' => 'required',
            'type' => 'required',
        ]);

        $admissionRequest = new Favoraite();
        $admissionRequest->user_id = $request->input("user_id");
        $admissionRequest->type_id = $request->input("type_id");
        $admissionRequest->type = $request->input("type");
        $store = $admissionRequest->save();

        if ($store == true) {
            return response()->json([
                'status' => true,
                'message' => 'Added To Whishlist.',
            ], 500);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Something Went Wrong.',
            ], 500);
        }
    }
}
