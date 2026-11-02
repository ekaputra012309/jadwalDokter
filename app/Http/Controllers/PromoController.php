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
            'gambar.*' => 'required|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:20480',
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
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = uniqid() . '.' . $extension;            

            // 🎥 Check if the file is a video
            if (in_array($extension, ['mp4', 'mov', 'avi'])) {
                // Store raw video directly without Intervention Image
                Storage::disk('public')->putFileAs('promos', $file, $filename);
            } else {
                // 📸 It's an image, safe to use Intervention Image
                $image = $manager->read($file)->toJpeg(50); // 50% quality
                Storage::disk('public')->put("promos/{$filename}", $image->toString());
            }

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
        // ✅ Fix 1: Validate as a single file item, not an array
        $request->validate([
            'tgl_awal'   => 'required|date',
            'tgl_akhir'  => 'required|date|after_or_equal:tgl_awal',
            'keterangan' => 'nullable|string|max:255',
            'gambar'     => 'nullable|file|mimes:jpeg,png,jpg,mp4,mov,avi|max:20480',
        ]);

        // Update basic text data
        $promo->tgl_awal    = $request->tgl_awal;
        $promo->tgl_akhir   = $request->tgl_akhir;
        $promo->keterangan  = $request->keterangan;

        if ($request->hasFile('gambar')) {
            // Delete old file safely (works for both images and videos)
            if ($promo->gambar && Storage::disk('public')->exists($promo->gambar)) {
                Storage::disk('public')->delete($promo->gambar);
            }

            $file = $request->file('gambar');
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = uniqid() . '.' . $extension;

            // ✅ Fix 2: Handle both image processing and raw video uploads
            if (in_array($extension, ['mp4', 'mov', 'avi'])) {
                // Store video file directly
                Storage::disk('public')->putFileAs('promos', $file, $filename);
            } else {
                // Process and store image file
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read($file)->toJpeg(50); // 50% quality
                Storage::disk('public')->put("promos/{$filename}", $image->toString());
            }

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
