<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:App-Banner-read', ['only' => ['index']]);
        $this->middleware('permission:App-Banner-add', ['only' => ['addBanner']]);
        $this->middleware('permission:App-Banner-delete', ['only' => ['delete']]);
    }
    public function index(Request $request)
    {
        $banners = Banner::orderBy('id', 'DESC')->get();

        $banners->map(function ($data) {
            $data->created_by = CreatedBy($data->created_by);
            $data->updated_by = updatedBy($data->updated_by);
        });

        if ($request->ajax()) {
            $html = view('admin.banner.banner-result', compact('banners'))->render();
            return response()->json([
                'html' => $html,


            ]);
        }
        return view('admin.banner.index', compact('banners'));
    }

    // public function getData()
    // {
    //     $banner = Banner::query();
    //     return DataTables::of($banner)
    //         ->addIndexColumn()
    //         ->editColumn("created_by", function ($data) {
    //             return  createdBy($data->created_by);
    //         })
    //         ->editColumn("updated_by", function ($data) {
    //             return  updatedBy($data->updated_by);
    //         })
    //         ->addColumn('banner', function ($data) {
    //             return $data->banner->getUrl();
    //         })
    //         ->make(true);
    // }

    public function addBanner(Request $request)
    {
        $request->validate([
            'banner' => 'required|image|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $banner =  Banner::updateOrCreate(
                [
                    'id' => $request->id
                ],
                [
                    'title' => 'App Banner',
                    'updated_by' => Auth::id(),
                ]
            );

            if ($request->hasFile('banner')) {
                $banner->clearMediaCollection('banner');
                $banner->addMediaFromRequest('banner')->toMediaCollection('banner');
            }
            DB::commit();

            if (isset($request->id) && !empty($request->id)) {
                $message = "Banner Updated";
            } else {
                $message = "Banner Added";
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getBannerDetail($id)
    {
        return Banner::where('id', $id)->first();
    }

    // public function changeStatus(Request $request)
    // {
    //     $ban = Banner::find($request->id);
    //     $ban->status = $request->status;
    //     $ban->save();
    //     return response()->json([
    //         'message' => 'status changed'
    //     ]);
    // }
    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $ban = Banner::findOrFail($id);
        if ($ban->status == 1) {
            $ban->status = 0;
        } else {
            $ban->status = 1;
        }
        $ban->save();
        return response()->json([
            "title" => "Added",
            "message" => "Status Successfully Changed",
            "icon" => "success",
            "status" => true,
        ]);
    }

    public function delete($id)
    {
        $banner = Banner::where('id', $id)->first();
        $banner->clearMediaCollection('banner');
        $banner->delete();
        return response()->json([
            'message' => 'Banner deleted successfully!'
        ]);
    }
}
