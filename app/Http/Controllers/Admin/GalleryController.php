<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class GalleryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:country-management-read', ['only' => ['index']]);
        $this->middleware('permission:country-management-add', ['only' => ['store']]);
        $this->middleware('permission:country-management-modify', ['only' => ['changeStatus']]);
        $this->middleware('permission:country-management-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $searchValue = $request->searchValue;


        $galleries = Gallery::select([
            'galleries.*','universities.name',
        ])->leftJoin('universities', 'universities.id', 'galleries.university_id')
            ->when($searchValue, function ($q) use ($searchValue) {
                $q->where('universities.name', 'like', '%' . $searchValue . '%');
            })->orderBy('id', 'DESC')->paginate(12);

        // dd($universityId);


        $universities = University::orderBy('id', 'DESC')->where('status', 1)->cursor();
        if ($request->ajax()) {
            $html = view('admin.gallery.gallery-result', compact('galleries'))->render();
            return response()->json([
                'html' => $html,
                'count' => $galleries->count()
            ]);
        }
        return view('admin.gallery.index', compact('universities', 'galleries'));
    }
    public function store(Request $request)
    {
        //   dd($request->all);
        $message = "You Have Successfully Created";
        $status = true;
        $request->validate(
            [
                'gallery_image' => 'required|image|max:2048',
                'university_id' => 'required',

            ],
            [
                'university_id.required' => 'The university field is required.',

            ]
        );
        $user_id = Auth::id();
        $university_id = $request->university_id;
        $images = $request->file('gallery_image');
        // dd($images);
        if ($images) {
            foreach ($images as $image) {
                $gallery = Gallery::create([
                    'university_id' => $request->university_id,
                    'status' => 1,
                    'created_by' => $user_id,

                ]);
                $gallery->addMedia($image)->toMediaCollection('gallery_images');
            }
        }
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $gallery = Gallery::find($id);
        if ($request->hasFile('gallery_image')) {
            $gallery->clearMediaCollection('gallery_images');
        }
        $gallery->delete();
        return response()->json([
            'message' => 'Data deleted successfully!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $gallery = Gallery::find($id);

        if ($gallery->status == 1) {
            $gallery->status = 0;
        } else {
            $gallery->status = 1;
        }
        $gallery->save();
        return response()->json([
            'status' => 'Successfully Changed Status'

        ]);
    }
}
