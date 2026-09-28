<?php

namespace App\Http\Controllers;

use App\Models\Holidays;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HolidaysController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Holidays',
        );
        return view('holidays.index', $data);
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Holidays::all();
            
            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
                })
                ->addColumn('date_holiday', function ($row) {
                    return \Carbon\Carbon::parse($row->date_holiday)->translatedFormat('l, d F Y');
                })
                ->rawColumns(['checkbox'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = array(
            'title' => 'Holidays',
        );
        return view('holidays.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date_holiday' => 'required|date',
            'keterangan' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        Holidays::create($request->all());
        return redirect('/holidays')->with('toast', [
            'type' => 'success', 
            'message' => 'Added Holidays successfully.',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Holidays $holidays)
    {
        $data = array(
            'title' => 'Holidays',
            'dataholidays' => $holidays,
        );
        return view('holidays.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Holidays $holidays)
    {
        $request->validate([
            'date_holiday' => 'required|date',
            'keterangan' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $holidays->update($request->all());
        return redirect('/holidays')->with('toast', [
            'type' => 'success', 
            'message' => 'Update Holidays successfully.',
        ]);
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        Holidays::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }
}
