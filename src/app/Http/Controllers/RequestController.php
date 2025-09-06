<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRequest;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'pending');

        $q = AttendanceRequest::with(['attendance','user'])
            ->where('user_id', auth()->id());

        $q = $tab === 'approved'
            ? $q->where('status', 'approved')
            : $q->where('status', 'pending');

        $requests = $q->orderByDesc('created_at')
                      ->paginate(20)
                      ->withQueryString();

        return view('requests.index', compact('requests','tab'));
    }

    public function show($id)
    {
        $req = AttendanceRequest::with(['attendance','user'])
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('attendances.pending', [
            'attendance'   => $req->attendance,
            'requestModel' => $req,
            'userName'     => optional($req->user)->name ?? auth()->user()->name,
        ]);
    }
}
