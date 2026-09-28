<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalHeader;
use App\Models\JadwalDetail;
use App\Models\Dokter;
use App\Models\Poliklinik;
use App\Models\Holidays;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Jadwal',
        );
        return view('jadwal.index', $data);
    }

    public function getJadwal(Request $request)
    {
        if ($request->ajax()) {
            $dokterId = $request->dokter_id;

            $data = JadwalHeader::with('details', 'user')
                ->where('template', '0')
                ->orderBy('tanggal', 'desc');

            return DataTables::of($data)
                ->addColumn('checkbox', function($row){
                    return '<input type="checkbox" class="row-checkbox" value="'.$row->id.'">';
                })
                ->addColumn('tanggal', function ($row) {
                    return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('l, d F Y');
                })
                ->addColumn('holiday', function ($row) {
                    return $row->holiday == '1' ? 'Ya' : 'Tidak';
                })
                ->rawColumns(['checkbox'])
                ->make(true);
        }
    }

    public function create()
    {
        $dokter = Dokter::with('poli')->get();
        $poli = Poliklinik::all();
        $template = JadwalHeader::where('template', '1')->get();
        $holidays = Holidays::all();

        $data = array(
            'title' => 'Jadwal',
            'datadokter' => $dokter,
            'datapoli' => $poli,
            'datenow' => \Carbon\Carbon::now()->format('Y-m-d'),
            'datatemplate' => $template,
            'dateholidays' => $holidays,
        );
        return view('jadwal.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date_format:Y-m-d',
            'holiday' => 'required|in:0,1',
            'user_id' => 'required|exists:users,id',

            'dokter_id' => 'required|array',
            'dokter_id.*' => 'required|exists:dokters,id',
            'poli_id' => 'required|array',
            'poli_id.*' => 'required|exists:polikliniks,id',
            'mulai' => 'nullable|array',
            'mulai.*' => 'nullable|date_format:H:i',
            'selesai' => 'nullable|array',
            'selesai.*' => 'nullable|date_format:H:i',
            'info' => 'required|array',
            'info.*' => 'required|in:0,1,2,3',
        ]);

        $exists = JadwalHeader::where('tanggal', $request->tanggal)->exists();

        if ($exists) {
            Carbon::setLocale('id');
        
            $tanggal = Carbon::createFromFormat('Y-m-d', $request->tanggal)
                ->translatedFormat('l, d F Y');
        
            return back()->with('toast', [
                'type' => 'danger',
                'message' => "Jadwal {$tanggal} sudah ada, mohon di cek kembali",
            ])->withInput();
        }

        DB::beginTransaction();

        try {
            // Step 1: Create Header
            $header = JadwalHeader::create([
                'tanggal'        => $request->tanggal,
                'template'       => $request->template,
                'holiday'        => $request->holiday,
                'user_id'        => $request->user_id,
                'nama_template'  => null, // Optional: only if you need for template
            ]);

            // Step 2: Loop Details
            $count = count($request->dokter_id);
            for ($i = 0; $i < $count; $i++) {
                JadwalDetail::create([
                    'jadwal_header_id' => $header->id,
                    'dokter_id'        => $request->dokter_id[$i],
                    'poli_id'          => $request->poli_id[$i],
                    'mulai'            => $request->mulai[$i],
                    'selesai'          => $request->selesai[$i],
                    'info'             => $request->info[$i],
                ]);
            }

            DB::commit();
            return redirect()->route('jadwal.index')->with('toast', [
                'type' => 'success',
                'message' => 'Jadwal berhasil disimpan.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Gagal menyimpan jadwal: ' . $e->getMessage(),
            ]);
        }
    }

    public function edit(JadwalHeader $jadwal)
    {
        $dokter = Dokter::with('poli')->get();
        $poli = Poliklinik::all();
        $template = JadwalHeader::where('template', '1')->get();
        $data = array(
            'title' => 'Jadwal',
            'datadokter' => $dokter,
            'datapoli' => $poli,
            'jadwal' => $jadwal->load('details'),
            'datatemplate' => $template,
        );
        return view('jadwal.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $header = JadwalHeader::findOrFail($id);
        $header->tanggal = $request->tanggal;
        $header->holiday = $request->holiday;
        $header->nama_template = $request->nama_template;
        $header->save();

        // Delete old details
        $header->details()->delete();

        // Loop and create new details with order
        foreach ($request->dokter_id as $index => $dokterId) {
            $header->details()->create([
                'dokter_id' => $dokterId,
                'poli_id' => $request->poli_id[$index],
                'mulai' => $request->mulai[$index],
                'selesai' => $request->selesai[$index],
                'info' => $request->info[$index],
                'user_id' => $request->user_id,
                'order' => $request->order[$index] ?? $index // Default to $index if order not found
            ]);
        }

        return redirect()->route('jadwal.index')->with('toast', [
            'type' => 'success',
            'message' => 'Jadwal berhasil diperbarui.'
        ]);
    }

    public function deleteJadwal(Request $request)
    {
        $ids = $request->ids;
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:jadwal_headers,id',
        ]);

        // Delete details first
        JadwalDetail::whereIn('jadwal_header_id', $ids)->delete();

        // Then delete headers
        JadwalHeader::whereIn('id', $ids)->delete();

        return response()->json(['success' => true]);
    }
}
