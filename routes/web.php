<?php

use Illuminate\Support\Facades\Route;

#Auth
use App\Http\Controllers\Auth\UserAuthController as AuthUserAuthController;
use App\Http\Controllers\Auth\PendidikAuthController as AuthPendidikAuthController;
use App\Http\Controllers\Auth\SantriAuthController as AuthSantriAuthController;

#Users -> Role Admin
use App\Http\Controllers\Main\UserController as MainUserController;
use App\Http\Controllers\Main\KurikulumController as MainKurikulumController;
use App\Http\Controllers\Main\SemesterController as MainSemesterController;
use App\Http\Controllers\Main\PeriodeController as MainPeriodeController;
use App\Http\Controllers\Main\PendidikController as MainPendidikController;
use App\Http\Controllers\Main\SantriController as MainSantriController;

use App\Http\Controllers\Main\SesiPembelajaranController as MainSesiPembelajaranController;
use App\Http\Controllers\Main\RombelController as MainRombelController;

// 17 - 08 - 2025 - Dadang Prakoso
use App\Http\Controllers\Main\AbsenPendidikController as MainAbsenPendidikController;
use App\Http\Controllers\Main\AbsenSantriController as MainAbsenSantriController;
use App\Http\Controllers\Main\AbsenFaceController as MainAbsenFaceController;

use App\Http\Controllers\Main\GajiController as MainGajiController;
use App\Http\Controllers\Main\SppController as MainSppController;
use App\Http\Controllers\Main\KeuanganController as MainKeuanganController;

use App\Http\Controllers\Pendidik\PendidikController as PendidikPendidikController;
use App\Http\Controllers\Pendidik\WalasController as PendidikWalasController;

use App\Http\Controllers\Santri\SantriController as SantriSantriController;

use App\Http\Controllers\DashboardController;

// EMIS utama (emis.test)
Route::domain("emis.test")->group(function () {
    // Public page on main domain
    Route::get("/", function () {
        return view("welcome");
    })->name("home");

    // Login/Logout for users (guard 'web')
    Route::get("login", [AuthUserAuthController::class, "showLoginForm"])->name(
        "login",
    );

    Route::post("login", [AuthUserAuthController::class, "login"])->name(
        "login.attempt",
    );

    Route::post("logout", [AuthUserAuthController::class, "logout"])->name(
        "logout",
    );

    // Routes that require login (any role)
    Route::middleware(["auth:web", "active:web"])->group(function () {
        // Route::get("/dashboard", function () {
        //     return view("user.dashboard");
        // })->name("dashboard");

        Route::get("/dashboard", [
            DashboardController::class,
            "userDashboard",
        ])->name("dashboard");
    });

    // Routes for admin only
    Route::middleware(["auth:web", "active:web", "role:admin"])->group(
        function () {
            // Lembaga
            Route::controller(MainUserController::class)
                ->prefix("lembaga")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.lembaga",
                    );
                    Route::get("/create", "create")->name(
                        "admin.lembaga.create",
                    );
                    Route::post("/store", "store")->name("admin.lembaga.store");
                    Route::get("/{id}", "show")->name("admin.lembaga.detail");
                    Route::put("/{id}", "update")->name("admin.lembaga.update");
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.lembaga.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.lembaga.destroy",
                    );
                });

            // Kurikulum
            Route::controller(MainKurikulumController::class)
                ->prefix("kurikulum")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.kurikulum",
                    );
                    Route::get("/create", "create")->name(
                        "admin.kurikulum.create",
                    );
                    Route::post("/store", "store")->name(
                        "admin.kurikulum.store",
                    );
                    Route::get("/{id}", "show")->name("admin.kurikulum.detail");
                    Route::put("/{id}", "update")->name(
                        "admin.kurikulum.update",
                    );
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.kurikulum.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.kurikulum.destroy",
                    );
                });

            // Semester
            Route::controller(MainSemesterController::class)
                ->prefix("semester")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.semester",
                    );
                    Route::get("/create", "create")->name(
                        "admin.semester.create",
                    );
                    Route::post("/store", "store")->name(
                        "admin.semester.store",
                    );
                    Route::get("/{id}", "show")->name("admin.semester.detail");
                    Route::put("/{id}", "update")->name(
                        "admin.semester.update",
                    );
                    // Route::put("/{id}/status", "statusUpdate")->name(
                    //     "admin.semester.status.update",
                    // );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.semester.destroy",
                    );
                });

            // Periode
            Route::controller(MainPeriodeController::class)
                ->prefix("periode")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.periode",
                    );
                    Route::get("/create", "create")->name(
                        "admin.periode.create",
                    );
                    Route::post("/store", "store")->name("admin.periode.store");
                    Route::get("/{id}", "show")->name("admin.periode.detail");
                    Route::put("/{id}", "update")->name("admin.periode.update");
                    // Route::put("/{id}/status", "statusUpdate")->name(
                    //     "admin.periode.status.update",
                    // );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.periode.destroy",
                    );
                });

            Route::controller(MainPendidikController::class)
                ->prefix("pendidik")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.pendidik",
                    );
                    Route::get("/create", "create")->name(
                        "admin.pendidik.create",
                    );
                    Route::post("/store", "store")->name(
                        "admin.pendidik.store",
                    );
                    Route::get("/{id}", "show")->name("admin.pendidik.detail");
                    Route::put("/{id}", "update")->name(
                        "admin.pendidik.update",
                    );
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.pendidik.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.pendidik.destroy",
                    );
                });

            Route::controller(MainSantriController::class)
                ->prefix("santri")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.santri",
                    );
                    Route::get("/create", "create")->name(
                        "admin.santri.create",
                    );
                    Route::post("/store", "store")->name("admin.santri.store");

                    Route::get("/get-rombel-by-nspq", "getRombelByNspq")->name(
                        "admin.santri.getRombelByNspq",
                    );
                    Route::get("/{id}", "show")->name("admin.santri.detail");
                    Route::put("/{id}", "update")->name("admin.santri.update");
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.santri.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.santri.destroy",
                    );
                });
        },
    );

    // Routes for lpq only
    Route::middleware(["auth:web", "active:web", "role:lpq"])->group(
        function () {
            // Route::get("/lpq", function () {
            //     return view("user.lpq.index");
            // })->name("lpq.home");

            Route::get("/dashboard-lembaga", [
                DashboardController::class,
                "userLembaga",
            ])->name("dashboard.lembaga");

            Route::controller(MainPendidikController::class)
                ->prefix("pendidik")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.pendidik",
                    );
                    Route::get("/create", "create")->name(
                        "admin.pendidik.create",
                    );
                    Route::post("/store", "store")->name(
                        "admin.pendidik.store",
                    );
                    Route::get("/{id}", "show")->name("admin.pendidik.detail");
                    Route::put("/{id}", "update")->name(
                        "admin.pendidik.update",
                    );
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.pendidik.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.pendidik.destroy",
                    );
                });

            Route::controller(MainSantriController::class)
                ->prefix("santri")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.santri",
                    );
                    Route::get("/create", "create")->name(
                        "admin.santri.create",
                    );
                    Route::post("/store", "store")->name("admin.santri.store");

                    Route::get("/get-rombel-by-nspq", "getRombelByNspq")->name(
                        "admin.santri.getRombelByNspq",
                    );
                    Route::get("/{id}", "show")->name("admin.santri.detail");
                    Route::put("/{id}", "update")->name("admin.santri.update");
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.santri.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.santri.destroy",
                    );
                });

            Route::controller(MainSesiPembelajaranController::class)
                ->prefix("sesiPembelajaran")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.sesiPembelajaran",
                    );
                    Route::get("/create", "create")->name(
                        "admin.sesiPembelajaran.create",
                    );
                    Route::post("/store", "store")->name(
                        "admin.sesiPembelajaran.store",
                    );
                    Route::get("/{id}", "show")->name(
                        "admin.sesiPembelajaran.detail",
                    );
                    Route::put("/{id}", "update")->name(
                        "admin.sesiPembelajaran.update",
                    );
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.sesiPembelajaran.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.sesiPembelajaran.destroy",
                    );
                });

            Route::controller(MainRombelController::class)
                ->prefix("rombel")
                ->group(function () {
                    Route::match(["get", "post"], "/", "index")->name(
                        "admin.rombel",
                    );
                    Route::get("/create", "create")->name(
                        "admin.rombel.create",
                    );
                    Route::post("/store", "store")->name("admin.rombel.store");
                    Route::get("/{id}", "show")->name("admin.rombel.detail");
                    Route::put("/{id}", "update")->name("admin.rombel.update");
                    Route::put("/{id}/status", "statusUpdate")->name(
                        "admin.rombel.status.update",
                    );
                    Route::delete("/{id}", "destroy")->name(
                        "admin.rombel.destroy",
                    );
                });

            // 17 - 9 - 2025
            Route::prefix("absen")->group(function () {
                Route::controller(MainAbsenPendidikCOntroller::class)
                    ->prefix("pendidik")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.absen.pendidik",
                        );
                        Route::get("/history", "history")->name(
                            "admin.absen.pendidik.history",
                        );
                        Route::post("/store", "store")->name(
                            "admin.absen.pendidik.store",
                        );
                        Route::put("/{id}", "update")->name(
                            "admin.absen.pendidik.update",
                        );
                        Route::delete("/{id}", "destroy")->name(
                            "admin.absen.pendidik.destroy",
                        );
                    });

                Route::controller(MainAbsenSantriCOntroller::class)
                    ->prefix("santri")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.absen.santri",
                        );
                        Route::get("/history", "history")->name(
                            "admin.absen.santri.history",
                        );
                        Route::post("/store", "store")->name(
                            "admin.absen.santri.store",
                        );
                        Route::put("/{id}", "update")->name(
                            "admin.absen.santri.update",
                        );
                        Route::delete("/{id}", "destroy")->name(
                            "admin.absen.santri.destroy",
                        );
                    });

                Route::controller(MainAbsenFaceController::class)
                    ->prefix("face")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.absen.face",
                        );
                        Route::get("/get-face", "getFaceDescriptors")->name(
                            "admin.absen.face.getFace",
                        );
                        Route::post("/do-absen", "doAbsen")->name(
                            "admin.absen.face.doAbsen",
                        );
                    });

                Route::controller(MainGajiController::class)
                    ->prefix("gaji")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.gaji",
                        );
                        Route::get("/create", "create")->name(
                            "admin.gaji.create",
                        );
                        Route::get("/export", "exportGaji")->name(
                            "admin.gaji.export",
                        );
                        Route::post("/store", "store")->name(
                            "admin.gaji.store",
                        );
                        Route::delete("/{id}", "destroy")->name(
                            "admin.gaji.destroy",
                        );
                    });

                Route::controller(MainSppController::class)
                    ->prefix("spp")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.spp",
                        );
                        Route::get("/create", "create")->name(
                            "admin.spp.create",
                        );
                        Route::post("/store", "store")->name("admin.spp.store");
                        Route::delete("/{id}", "destroy")->name(
                            "admin.spp.destroy",
                        );
                    });

                Route::controller(MainKeuanganController::class)
                    ->prefix("keuangan")
                    ->group(function () {
                        Route::match(["get", "post"], "/", "index")->name(
                            "admin.keuangan",
                        );
                        Route::get("/create", "create")->name(
                            "admin.keuangan.create",
                        );
                        Route::get("/export", "exportKeuangan")->name(
                            "admin.keuangan.export",
                        );
                        Route::post("/store", "store")->name(
                            "admin.keuangan.store",
                        );
                        Route::delete("/{id}", "destroy")->name(
                            "admin.keuangan.destroy",
                        );
                    });
            });
        },
    );
});

// Pendidik domain pendidik.emis.test (guard pendidik)
Route::domain("pendidik.emis.test")->group(function () {
    Route::get("login", [
        AuthPendidikAuthController::class,
        "showLoginForm",
    ])->name("pendidik.login");

    Route::post("login", [AuthPendidikAuthController::class, "login"])->name(
        "pendidik.login.attempt",
    );

    Route::post("logout", [AuthPendidikAuthController::class, "logout"])->name(
        "pendidik.logout",
    );

    Route::middleware(["auth:pendidik", "active:pendidik"])->group(function () {
        Route::get("/dashboard", [
            DashboardController::class,
            "pendidikDashboard",
        ])->name("pendidik.dashboard");

        Route::get("/dashboard-lembaga", [
            DashboardController::class,
            "pendidikLembaga",
        ])->name("pendidik.dashboard.lembaga");

        Route::controller(PendidikPendidikController::class)
            ->prefix("pendidik")
            ->group(function () {
                Route::get("/profile", "profile")->name("pendidik.profile");
                Route::get("/gaji", "gaji")->name("pendidik.gaji");
                Route::get("/absen", "absen")->name("pendidik.absen");
            });

        Route::controller(PendidikWalasController::class)
            ->prefix("walas")
            ->group(function () {
                Route::get("/rombel", "rombel")->name("walas.rombel");
                // Route::get("/rombel/{id}", "rombelDetail")->name(
                //     "walas.rombelDetail",
                // );
                Route::get("/santri", "santri")->name("walas.santri");

                Route::prefix("absen")->group(function () {
                    Route::match(["get", "post"], "/", "absenSantri")->name(
                        "walas.absenSantri",
                    );
                    Route::get("/history", "absenSantriHistory")->name(
                        "walas.absenSantri.history",
                    );
                    Route::post("/store", "absenSantriStore")->name(
                        "walas.absenSantri.store",
                    );
                    Route::put("/{id}", "absenSantriUpdate")->name(
                        "walas.absenSantri.update",
                    );
                    Route::delete("/{id}", "absenSantriDestroy")->name(
                        "walas.absenSantri.destroy",
                    );
                });
            });
    });
});

// Santri domain santri.emis.test (guard santri)
Route::domain("santri.emis.test")->group(function () {
    Route::get("/", function () {
        return view("santri.welcome");
    });

    Route::get("login", [
        AuthSantriAuthController::class,
        "showLoginForm",
    ])->name("santri.login");

    Route::post("login", [AuthSantriAuthController::class, "login"])->name(
        "santri.login.attempt",
    );

    Route::post("logout", [AuthSantriAuthController::class, "logout"])->name(
        "santri.logout",
    );

    Route::middleware(["auth:santri", "active:santri"])->group(function () {
        Route::get("/dashboard", [
            DashboardController::class,
            "santriDashboard",
        ])->name("santri.dashboard");

        Route::get("/dashboard-lembaga", [
            DashboardController::class,
            "santriLembaga",
        ])->name("santri.dashboard.lembaga");

        // Next
        Route::controller(SantriSantriController::class)
            ->prefix("santri")
            ->group(function () {
                Route::get("/profile", "profile")->name("santri.profile");
                Route::get("/spp", "spp")->name("santri.spp");
                Route::get("/absen", "absen")->name("santri.absen");
            });
    });
});
