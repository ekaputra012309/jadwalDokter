<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'User',
        );
        return view('user.index', $data);
    }

    public function getData(Request $request)
    {
        $user_log = auth()->user()->id;

        if ($request->ajax()) {
            $data = User::with('levels')
                        ->where('id', '!=', $user_log)
                        ->where('role_id', '!=', 1);
            
            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
                })
                ->addColumn('nama_level', function ($row) {
                    return $row->levels->nama_level ?? '-';
                })
                ->rawColumns(['checkbox'])
                ->make(true);
        }
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        User::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }
}
