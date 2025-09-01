<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalHeader;
use App\Models\User;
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

        return view('auth.home', compact('headers', 'today'));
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

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                ->groupBy('poli.kode_poli'); // Group by kode_poli instead of ID

        return view('auth.home2', compact('headers', 'today', 'grouped'));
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

        $grouped = collect($headers)->flatMap(fn($h) => $h->details)
                    ->groupBy('poli.kode_poli');

        return view('auth.preview', compact('headers', 'today', 'grouped'));
    }

    public function editProfile()
    {
        $data = array(
            'title' => 'Profile',
        );
        return view('auth.profile', $data);
    }
}
