<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalHeader as Template;
use App\Models\JadwalDetail;
use App\Models\Dokter;
use App\Models\Poliklinik;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TemplateController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Template',
        );
        return view('template.index', $data);
    }

    public function getTemplate(Request $request)
    {
        if ($request->ajax()) {
            $dokterId = $request->dokter_id;

            $data = Template::with('details')
                ->where('template', '1');

            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
                })
                ->addColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->translatedFormat('d F Y');
                })
                ->rawColumns(['checkbox'])
                ->make(true);
        }
    }

    public function create()
    {
        $dokter = Dokter::with('poli')->get();
        $poli = Poliklinik::all();
        $data = array(
            'title' => 'Template',
            'datadokter' => $dokter,
            'datapoli' => $poli,
        );
        return view('template.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required|string|max:255',
            'dokter_id' => 'required|array|min:1',
            'dokter_id.*' => 'required|exists:dokters,id',
            'poli_id.*' => 'required|exists:polikliniks,id',
            'mulai.*' => 'nullable|date_format:H:i',
            'selesai.*' => 'nullable|date_format:H:i',
            'info.*' => 'required|in:0,1,2',
        ]);
    
        DB::beginTransaction();
    
        try {
            // 1. Create JadwalHeader
            $header = Template::create([
                'nama_template' => $request->nama_template,
                'template' => $request->template,
                'user_id' => $request->user_id,
                'tanggal' => now(), // or set manually if you prefer
            ]);
    
            // 2. Loop and insert JadwalDetail
            $count = count($request->dokter_id);
    
            for ($i = 0; $i < $count; $i++) {
                JadwalDetail::create([
                    'jadwal_header_id' => $header->id,
                    'dokter_id' => $request->dokter_id[$i],
                    'poli_id' => $request->poli_id[$i],
                    'mulai' => $request->mulai[$i],
                    'selesai' => $request->selesai[$i],
                    'info' => $request->info[$i],
                ]);
            }
    
            DB::commit();
    
            return redirect()->route('template.index')->with('toast', [
                'type' => 'success',
                'message' => 'Template jadwal berhasil disimpan.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
    
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ]);
        }
    }

    public function edit(Template $template)
    {
        $dokter = Dokter::with('poli')->get();
        $poli = Poliklinik::all();
        $data = array(
            'title' => 'Template',
            'datadokter' => $dokter,
            'datapoli' => $poli,
            'template' => $template->load('details'),
        );
        return view('template.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $header = Template::findOrFail($id);
        $header->nama_template = $request->nama_template;
        $header->save();

        // delete old details
        $header->details()->delete();

        foreach ($request->dokter_id as $index => $dokterId) {
            $header->details()->create([
                'dokter_id' => $dokterId,
                'poli_id' => $request->poli_id[$index],
                'mulai' => $request->mulai[$index],
                'selesai' => $request->selesai[$index],
                'info' => $request->info[$index],
                'user_id' => $request->user_id
            ]);
        }

        return redirect()->route('template.index')->with('toast', [
            'type' => 'success',
            'message' => 'Template jadwal berhasil diperbarui.'
        ]);
    }

    public function deleteTemplate(Request $request)
    {
        $ids = $request->ids;
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:jadwal_headers,id',
        ]);

        // Delete details first
        JadwalDetail::whereIn('jadwal_header_id', $ids)->delete();

        // Then delete headers
        Template::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }

    public function load($id)
    {
        $template = Template::with('details')->findOrFail($id);
        return response()->json($template);
    }

}
