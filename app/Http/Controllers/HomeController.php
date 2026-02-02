<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalHeader;
use App\Models\User;
use App\Models\SPromo;
use App\Models\SInfo;
use App\Models\SDokter;
use App\Models\SettingSlider;
use App\Models\Fasilitas;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        $headers = JadwalHeader::with([
            'details.dokter.poli', // make sure relationships exist
        ])
        ->whereDate('tanggal', $today)
        ->where('template', '0') // only non-template if needed
        ->get();

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                ->groupBy('poli.kode_poli'); // Group by kode_poli instead of ID

        // Get promo images that are valid for today
        $promos = SPromo::where('tgl_awal', '<=', $today)
            ->where('tgl_akhir', '>=', $today)
            ->get();
        $setslider = SettingSlider::first();
        $fasilitas = Fasilitas::all();

        $infos = SInfo::all();
        $dokters = SDokter::all();

        return view('auth.home', compact('headers', 'today', 'grouped', 'promos', 'infos', 'dokters', 'setslider', 'fasilitas'));
    }

    public function index2()
    {
        $today = Carbon::today()->format('Y-m-d');

        $headers = JadwalHeader::with([
            'details.dokter.poli', // make sure relationships exist
        ])
        ->whereDate('tanggal', $today)
        ->where('template', '0') // only non-template if needed
        ->get();

        $fasilitas = Fasilitas::all();

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                ->groupBy('poli.kode_poli'); // Group by kode_poli instead of ID

        return view('auth.home2', compact('headers', 'today', 'grouped', 'fasilitas'));
    }

    public function index3()
    {
        $today = Carbon::today()->format('Y-m-d');

        $headers = JadwalHeader::with([
            'details.dokter.poli', // make sure relationships exist
        ])
        ->whereDate('tanggal', $today)
        ->where('template', '0') // only non-template if needed
        ->get();

        $fasilitas = Fasilitas::all();

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                ->groupBy('poli.kode_poli'); // Group by kode_poli instead of ID

        return view('auth.home3', compact('headers', 'today', 'grouped', 'fasilitas'));
    }

    public function preview($id)
    {
        $today = Carbon::today()->format('Y-m-d');

        $headersQuery = JadwalHeader::with([
            'details.dokter.poli',
        ])
        ->where('template', '0')
        ->where('id', $id);

        $headers = $headersQuery->get();
        $fasilitas = Fasilitas::all();

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                    ->groupBy('poli.kode_poli');

        return view('auth.preview', compact('headers', 'today', 'grouped', 'fasilitas'));
    }

    public function editProfile()
    {
        $data = array(
            'title' => 'Profile',
        );
        return view('auth.profile', $data);
    }

    public function editSlider()
    {
        $data = array(
            'title' => 'Setting Slider',
            'dataslider' => SettingSlider::first(),
        );
        return view('auth.setting_slider', $data);
    }

    public function updateSlider(Request $request, SettingSlider $setSlider)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'jadwal_time'      => 'required|integer',
            'other_time'       => 'required|integer',
            'group_per_dokter' => 'required|integer',
            'group_per_promo'  => 'required|integer',
            'group_per_info'   => 'required|integer',
        ]);

        $setSlider->update($request->only([
            'user_id',
            'jadwal_time',
            'other_time',
            'group_per_dokter',
            'group_per_promo',
            'group_per_info',
        ]));

        return redirect('/slider/edit')->with('toast', [
            'type' => 'success', 
            'message' => 'Update setting slider successfully.',
        ]);
    }

}
