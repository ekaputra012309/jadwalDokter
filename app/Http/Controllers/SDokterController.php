<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SDokter;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class SDokterController extends Controller
{
    public function index()
    {
        $sdokters = SDokter::latest()->get();

        // Format each sdokter's periode
        foreach ($sdokters as $sdokter) {
            $sdokter->periode = Carbon::parse($sdokter->tgl_awal)->translatedFormat('d F Y') .
                            ' s/d ' .
                            Carbon::parse($sdokter->tgl_akhir)->translatedFormat('d F Y');
        }

        $data = array(
            'title' => 'Dokter',
            'sdokters' => $sdokters,
        );
        return view('sdokter.index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Dokter',
        );
        return view('sdokter.add', $data);
    }

    public function store(Request $request)
    {
        // ✅ Validate input
        $request->validate([
            'user_id'       => 'required|exists:users,id',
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
            Storage::disk('public')->put("dokters/{$filename}", $image->toString());

            // Save to DB
            SDokter::create([
                'user_id'     => $request->user_id,
                'gambar'      => "dokters/{$filename}",
                'keterangan'  => $keteranganList[$index],
            ]);
        }

        return redirect('/sdokter')->with('toast', [
            'type' => 'success', 
            'message' => 'Data sdokter berhasil disimpan.',
        ]);
    }

    public function edit(SDokter $sdokter)
    {
        $data = array(
            'title' => 'Dokter',
            'datasdokter' => $sdokter,
        );
        return view('sdokter.edit', $data);
    }

    public function update(Request $request, SDokter $sdokter)
    {
        $request->validate([
            'keterangan'   => 'nullable|string|max:255',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data
        $sdokter->keterangan  = $request->keterangan;

        $manager = new ImageManager(new GdDriver());

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($sdokter->gambar && Storage::disk('public')->exists($sdokter->gambar)) {
                Storage::disk('public')->delete($sdokter->gambar);
            }

            // Simpan gambar baru
            $file = $request->file('gambar');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $image = $manager->read($file)->toJpeg(50); // 50 = 50% quality (for JPEG only)            
            Storage::disk('public')->put("dokters/{$filename}", $image->toString());

            $sdokter->gambar = "dokters/{$filename}";
        }

        $sdokter->save();

        return redirect('/sdokter')->with('toast', [
            'type' => 'success', 
            'message' => 'sdokter berhasil diperbarui.',
        ]);
    }

    public function destroy(SDokter $sdokter)
    {
        // Delete the image file from storage
        if ($sdokter->gambar && Storage::disk('public')->exists($sdokter->gambar)) {
            Storage::disk('public')->delete($sdokter->gambar);
        }

        $sdokter->delete();

        return redirect('/sdokter')->with('toast', [
            'type' => 'success', 
            'message' => 'sdokter berhasil dihapus.',
        ]);
    }
}
