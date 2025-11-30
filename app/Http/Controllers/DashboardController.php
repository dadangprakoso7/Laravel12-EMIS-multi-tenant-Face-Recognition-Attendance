<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Rombel;
use App\Models\Pendidik;
use App\Models\Santri;
use App\Models\User;

use App\Models\Semester;

use App\Models\Periode;

use App\Models\SesiPembelajaran;
use App\Models\Kurikulum;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function userDashboard()
    {
        $periode = Periode::where("status", "on-going")->first();
        $semester = Semester::where("status", "on-going")->first();

        $lembaga = User::where("role", "lpq")->count();
        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $kurikulums = Kurikulum::all();
        return view(
            "user.dashboard",
            compact([
                "periode",
                "semester",
                "lembaga",
                "pendidik",
                "santri",
                "kurikulums",
            ]),
        );
    }

    public function pendidikDashboard()
    {
        $periode = Periode::where("status", "on-going")->first();
        $semester = Semester::where("status", "on-going")->first();

        $lembaga = User::where("role", "lpq")->count();
        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $kurikulums = Kurikulum::all();
        return view(
            "pendidik.dashboard",
            compact([
                "periode",
                "semester",
                "lembaga",
                "pendidik",
                "santri",
                "kurikulums",
            ]),
        );
    }

    public function santriDashboard()
    {
        $periode = Periode::where("status", "on-going")->first();
        $semester = Semester::where("status", "on-going")->first();

        $lembaga = User::where("role", "lpq")->count();
        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $kurikulums = Kurikulum::all();
        return view(
            "santri.dashboard",
            compact([
                "periode",
                "semester",
                "lembaga",
                "pendidik",
                "santri",
                "kurikulums",
            ]),
        );
    }

    public function userLembaga()
    {
        $getNspq = Auth::user()->nspq;
        $lembaga = User::where("nspq", $getNspq)->first();

        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $rombel = Rombel::count();
        $sesiPembelajaran = SesiPembelajaran::count();
        return view(
            "user.dashboard-lembaga",
            compact([
                "rombel",
                "sesiPembelajaran",
                "lembaga",
                "pendidik",
                "santri",
            ]),
        );
    }

    public function pendidikLembaga()
    {
        $getNspq = Auth::guard("pendidik")->user()->nspq;
        $lembaga = User::where("nspq", $getNspq)->first();

        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $rombel = Rombel::count();
        $sesiPembelajaran = SesiPembelajaran::count();
        return view(
            "pendidik.dashboard-lembaga",
            compact([
                "rombel",
                "sesiPembelajaran",
                "lembaga",
                "pendidik",
                "santri",
            ]),
        );
    }

    public function santriLembaga()
    {
        $getNspq = Auth::guard("santri")->user()->nspq;
        $lembaga = User::where("nspq", $getNspq)->first();

        $pendidik = Pendidik::count();
        $santri = Santri::count();

        $rombel = Rombel::count();
        $sesiPembelajaran = SesiPembelajaran::count();
        return view(
            "santri.dashboard-lembaga",
            compact([
                "rombel",
                "sesiPembelajaran",
                "lembaga",
                "pendidik",
                "santri",
            ]),
        );
    }
}
