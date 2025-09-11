<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SInfo;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class InfoController extends Controller
{
    public function index()
    {
        $infos = SInfo::latest()->get();

        // Format each info's periode
        foreach ($infos as $info) {
            $info->periode = Carbon::parse($info->tgl_awal)->translatedFormat('d F Y') .
                            ' s/d ' .
                            Carbon::parse($info->tgl_akhir)->translatedFormat('d F Y');
        }

        $data = array(
            'title' => 'Info',
            'infos' => $infos,
        );
        return view('info.index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Info',
        );
        return view('info.add', $data);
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
            Storage::disk('public')->put("infos/{$filename}", $image->toString());

            // Save to DB
            SInfo::create([
                'user_id'     => $request->user_id,
                'gambar'      => "infos/{$filename}",
                'keterangan'  => $keteranganList[$index],
            ]);
        }

        return redirect('/info')->with('toast', [
            'type' => 'success', 
            'message' => 'Data info berhasil disimpan.',
        ]);
    }

    public function edit(Sinfo $info)
    {
        $data = array(
            'title' => 'Info',
            'datainfo' => $info,
        );
        return view('info.edit', $data);
    }

    public function update(Request $request, Sinfo $info)
    {
        $request->validate([
            'keterangan'   => 'nullable|string|max:255',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data
        $info->keterangan  = $request->keterangan;

        $manager = new ImageManager(new GdDriver());

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($info->gambar && Storage::disk('public')->exists($info->gambar)) {
                Storage::disk('public')->delete($info->gambar);
            }

            // Simpan gambar baru
            $file = $request->file('gambar');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $image = $manager->read($file)->toJpeg(50); // 50 = 50% quality (for JPEG only)            
            Storage::disk('public')->put("infos/{$filename}", $image->toString());

            $info->gambar = "infos/{$filename}";
        }

        $info->save();

        return redirect('/info')->with('toast', [
            'type' => 'success', 
            'message' => 'info berhasil diperbarui.',
        ]);
    }

    public function destroy(Sinfo $info)
    {
        // Delete the image file from storage
        if ($info->gambar && Storage::disk('public')->exists($info->gambar)) {
            Storage::disk('public')->delete($info->gambar);
        }

        $info->delete();

        return redirect('/info')->with('toast', [
            'type' => 'success', 
            'message' => 'info berhasil dihapus.',
        ]);
    }
}
