<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SPromo;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class PromoController extends Controller
{
    public function index()
    {
        $promos = SPromo::latest()->get();

        // Format each promo's periode
        foreach ($promos as $promo) {
            $promo->periode = Carbon::parse($promo->tgl_awal)->translatedFormat('d F Y') .
                            ' s/d ' .
                            Carbon::parse($promo->tgl_akhir)->translatedFormat('d F Y');
        }

        $data = array(
            'title' => 'Promo',
            'promos' => $promos,
        );
        return view('promo.index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Promo',
        );
        return view('promo.add', $data);
    }

    public function store(Request $request)
    {
        // ✅ Validate input
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'tgl_awal'      => 'required|date',
            'tgl_akhir'     => 'required|date|after_or_equal:tgl_awal',
            'gambar'        => 'required|array',
            'gambar.*'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan'    => 'array',
            'keterangan.*'  => 'nullable|string|max:255',
        ]);

        // ✅ Check matching counts
        $gambarFiles = $request->file('gambar');
        $keteranganList = $request->input('keterangan');

        if (count($gambarFiles) !== count($keteranganList)) {
            return back()->withErrors(['msg' => 'Jumlah gambar dan keterangan tidak sama.']);
        }

        $manager = new ImageManager(new GdDriver());

        // ✅ Loop and insert each pair
        foreach ($gambarFiles as $index => $file) {
            // Store the uploaded file
            // Generate unique filename
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();            
            $image = $manager->read($file)->toJpeg(50); // 50 = 50% quality (for JPEG only)            
            Storage::disk('public')->put("promos/{$filename}", $image->toString());

            // Save to DB
            SPromo::create([
                'user_id'     => $request->user_id,
                'tgl_awal'    => $request->tgl_awal,
                'tgl_akhir'   => $request->tgl_akhir,
                'gambar'      => "promos/{$filename}",
                'keterangan'  => $keteranganList[$index],
            ]);
        }

        return redirect('/promo')->with('toast', [
            'type' => 'success', 
            'message' => 'Data promo berhasil disimpan.',
        ]);
    }

    public function edit(SPromo $promo)
    {
        $data = array(
            'title' => 'Promo',
            'datapromo' => $promo,
        );
        return view('promo.edit', $data);
    }

    public function update(Request $request, SPromo $promo)
    {
        $request->validate([
            'tgl_awal'     => 'required|date',
            'tgl_akhir'    => 'required|date|after_or_equal:tgl_awal',
            'keterangan'   => 'nullable|string|max:255',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data
        $promo->tgl_awal    = $request->tgl_awal;
        $promo->tgl_akhir   = $request->tgl_akhir;
        $promo->keterangan  = $request->keterangan;

        $manager = new ImageManager(new GdDriver());

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($promo->gambar && Storage::disk('public')->exists($promo->gambar)) {
                Storage::disk('public')->delete($promo->gambar);
            }

            // Simpan gambar baru
            $file = $request->file('gambar');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $image = $manager->read($file)->toJpeg(50); // 50 = 50% quality (for JPEG only)            
            Storage::disk('public')->put("promos/{$filename}", $image->toString());

            $promo->gambar = "promos/{$filename}";
        }

        $promo->save();

        return redirect('/promo')->with('toast', [
            'type' => 'success', 
            'message' => 'Promo berhasil diperbarui.',
        ]);
    }

    public function destroy(SPromo $promo)
    {
        // Delete the image file from storage
        if ($promo->gambar && Storage::disk('public')->exists($promo->gambar)) {
            Storage::disk('public')->delete($promo->gambar);
        }

        $promo->delete();

        return redirect('/promo')->with('toast', [
            'type' => 'success', 
            'message' => 'Promo berhasil dihapus.',
        ]);
    }
}
