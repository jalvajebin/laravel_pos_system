<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stream;
use Illuminate\Http\Request;

class StreamController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:course-management-read', ['only' => ['index']]);
        $this->middleware('permission:course-management-add', ['only' => ['store']]);
        $this->middleware('permission:course-management-modify', ['only' => ['edit']]);
        $this->middleware('permission:course-management-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $stream = Stream::orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            $html = view('admin.stream.stream-result', compact('stream'))->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        return view('admin.stream.index', compact('stream'));
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'stream' => 'required|max:200',
            ],
            [
                'stream.required' => 'The specialization field is required.',
                'stream.max' => 'The specialization must not be greater than 200 characters.',

            ]
        );

        $stream = new Stream();
        $stream->name = $request->input('stream');
        $stream->status = 1;
        $store = $stream->save();

        if ($store == true) {
            $title = "Added";
            $message = "You Have Successfully Created";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }

    public function changeStatus(Request $request)
    {
        $id = $request->id;
        $stream = Stream::find($id);

        if ($stream->status == 1) {
            $stream->status = 0;
        } else {
            $stream->status = 1;
        }
        $stream->save();
        return response()->json([
            "message" => "Status Successfully Changed",
            "status" => true,
        ]);
    }

    public function edit($id)
    {
        $stream = Stream::find($id);
        return response()->json([
            'status' => true,
            'data' => $stream
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
                'stream' => 'required|max:200',
            ],
            [
                'stream.required' => 'The specialization field is required.',
                'stream.max' => 'The specialization must not be greater than 200 characters.',

            ]
        );
        $message = "You Have Made No Changes To Save";
        $title = "Failed";
        $icon = "danger";
        $status = false;

        $stream = Stream::find($id);
        $stream->name = $request->input('stream');
        $stream->status = 1;

        $store = $stream->save();

        if ($store == true) {
            $title = "Updated";
            $message = "You Have Successfully Updated";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }

    public function destroy($id)
    {
        $stream = Stream::find($id);
        $destroy = $stream->delete();

        if ($destroy) {
            $title = "Deleted";
            $message = "You Have Successfully Deleted";
            $icon = "success";
            $status = true;
        } else {
            $title = "Failed";
            $message = "Something Went Wrong";
            $icon = "danger";
            $status = false;
        }

        return response()->json([
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'status' => $status,
        ]);
    }
}
