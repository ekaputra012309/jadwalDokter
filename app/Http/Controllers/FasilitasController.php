<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = array(
            'title' => 'Fasilitas',
        );
        return view('fasilitas.index', $data);
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Fasilitas::all();
            
            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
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
            'title' => 'Fasilitas',
        );
        return view('fasilitas.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        Fasilitas::create($request->all());
        return redirect('/fasilitass')->with('toast', [
            'type' => 'success', 
            'message' => 'Added Fasilitas successfully.',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fasilitas $fasilitass)
    {
        $data = array(
            'title' => 'Fasilitas',
            'datafasilitas' => $fasilitass,
        );
        return view('fasilitas.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fasilitas $fasilitass)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        $fasilitass->update($request->all());
        return redirect('/fasilitass')->with('toast', [
            'type' => 'success', 
            'message' => 'Update Fasilitas successfully.',
        ]);
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        Fasilitas::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }
}
