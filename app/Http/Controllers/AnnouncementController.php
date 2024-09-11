<?php

namespace App\Http\Controllers;

use App\Jobs\NotificationJob;
use App\Jobs\PushNotify;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function index()
    {
        $customer = User::where('is_admin', 0)->where('status', 1)->orderBy('id', 'desc')->cursor();
        return view('admin.announcement.index', compact('customer'));
    }

    public function getData()
    {
        $data = Notification::where('announcement', 1)->orderBy('id', 'DESC');
        return DataTables::of($data)->addIndexColumn()
            ->editColumn('created_by', function ($data) {
                $user = User::where('id', $data->created_by)->first()->name ?? "";
                return '<span style="color: rgb(41 144 69);">' . $user . '</span>';
            })
            ->editColumn("user_id", function ($data) {
                return User::where('id', $data->user_id)->first()->name ?? "";
            })
            ->editColumn('created_at', function ($data) {
                return Carbon::parse($data->created_at)->format("Y-m-d H:i:s");
            })
            ->rawColumns(['created_by'])
            ->make(true);
    }

    public function addAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'users' => 'required',
            'description' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $user_selected = array();
            foreach ($request->users as $user) {
                if ($user == "All") {
                    $user_selected = User::where('is_admin', 0)->where('status', 1)->pluck('id')->toArray();
                } else {
                    array_push($user_selected, (int)$user);
                }
            }
            $data = [
                'title' => $request->title,
                'body' => $request->description,
                'type' => 'api',
                'announcement' => 1,
                'user_ids' => $user_selected,
            ];

            NotificationJob::dispatch($data, Auth::user()->id);
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Announcement Added']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        $data = Notification::where('id', $id)->first();
        $data->delete();
        return response()->json(['success' => true, 'message' => 'deleted']);
    }
}
