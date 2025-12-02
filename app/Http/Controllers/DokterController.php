<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poliklinik;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = array(
            'title' => 'Dokter',
        );
        return view('dokter.index', $data);
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = Dokter::with('poli');

            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
                })
                ->addColumn('foto', function($row) {
                    $imagePath = $row->foto && Storage::disk('public')->exists($row->foto)
                        ? asset('storage/' . $row->foto)
                        : asset('storage/foto/dokter.png');

                    return '<img src="' . $imagePath . '" width="50" height="50" class="rounded-3" />';
                })
                ->filterColumn('poli.nama_poli', function($query, $keyword) {
                    $query->whereHas('poli', function($q) use ($keyword) {
                        $q->where('nama_poli', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('poli.nama_poli', function ($row) {
                    return $row->poli->nama_poli ?? '-';
                })
                ->addColumn('status', function ($row) {
                    return $row->status == '1'
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-danger">Nonaktif</span>';
                })
                ->addColumn('status_raw', function ($row) {
                    return $row->status;
                })
                ->rawColumns(['checkbox', 'foto', 'status']) // ✅ declare 'foto' as raw HTML
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $poli = Poliklinik::all();
        $data = array(
            'title' => 'Dokter',
            'datapoli' => $poli,
        );
        return view('dokter.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'nama_singkat' => 'nullable|string|max:255',
            'poli_id' => 'required|exists:polikliniks,id',
            'keterangan' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        Dokter::create($request->all());
        return redirect('/dokter')->with('toast', [
            'type' => 'success', 
            'message' => 'Added dokter successfully.',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        $poli = Poliklinik::all();
        $data = array(
            'title' => 'Dokter',
            'datapoli' => $poli,
            'dokter' => $dokter,
        );
        return view('dokter.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'nama_singkat' => 'nullable|string|max:255',
            'poli_id' => 'required|exists:polikliniks,id',
            'keterangan' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nama_dokter' => $request->nama_dokter,
            'nama_singkat' => $request->nama_singkat,
            'poli_id'     => $request->poli_id,
            'keterangan'  => $request->keterangan,
            'user_id'     => $request->user_id,
        ];
    
        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($dokter->foto && Storage::disk('public')->exists($dokter->foto)) {
                Storage::disk('public')->delete($dokter->foto);
            }
    
            // Save new compressed image
            $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
    
            $manager = new ImageManager(new GdDriver());
            $image = $manager->read($file)->toJpeg(50); // compress to 50%
            Storage::disk('public')->put("foto/{$filename}", $image->toString());
    
            // Add new filename to update data
            $data['foto'] = "foto/{$filename}";
        }
    
        // Update dokter
        $dokter->update($data);
        return redirect('/dokter')->with('toast', [
            'type' => 'success', 
            'message' => 'Update dokter successfully.',
        ]);
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        Dokter::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }

    public function toggleStatus($id, Request $request)
    {
        $dokter = Dokter::findOrFail($id);
        $dokter->status = $request->status;
        $dokter->save();

        return response()->json(['success' => true]);
    }

    public function addJadwal(Dokter $dokter)
    {
        $poli = Poliklinik::all();
        $data = array(
            'title' => 'Jadwal',
            'datapoli' => $poli,
            'dokter' => $dokter,
        );
        return view('dokter.jadwal', $data);
    }

   

    
}
