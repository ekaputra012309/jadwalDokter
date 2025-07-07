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

    public function editProfile()
    {
        $data = array(
            'title' => 'Profile',
        );
        return view('auth.profile', $data);
    }
}
