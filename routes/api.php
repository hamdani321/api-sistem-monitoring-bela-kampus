<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\FileController;
use App\Http\Controllers\API\KegiatanLaporanController;
use App\Http\Controllers\API\KelasController;
use App\Http\Controllers\API\SekolahController;

use App\Http\Controllers\API\MahasiswaController;
use App\Http\Controllers\API\PortalController;
use App\Http\Controllers\API\ProdiController;
use App\Http\Controllers\API\RegistrasiAnggotaController;
use App\Http\Controllers\API\RegistrasiController;
use App\Http\Controllers\API\ReportKegiatanController;
use App\Http\Controllers\API\TahunAjaranController;
use App\Http\Controllers\API\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/user', [UsersController::class, 'user'])->middleware('auth:sanctum');

Route::middleware("auth:sanctum")->group(function () {

    Route::get('/dashboard-admin', [DashboardController::class, 'dashboard_admin']);
    Route::get('/dashboard-mahasiswa', [DashboardController::class, 'dashboard_mahasiswa']);

    //Sekolah
    Route::apiResource('sekolah', SekolahController::class);

    //mahasiswa
    Route::apiResource('mahasiswa', MahasiswaController::class);
    Route::get('/mahasiswa/invitation/{kelompokId}', [MahasiswaController::class, "get_mahasiswa_invitation"]);

    //portal
    Route::get("/portal/download", [PortalController::class, 'download_excel']);
    Route::apiResource('portal', PortalController::class);
    Route::get('/portal/{portalId}/kelompok/{kelompokI}', [PortalController::class, 'get_kelompok_portal']);
    Route::post('/portal/registrasi', [PortalController::class, 'registrasi_portal']);
    Route::get("/portal/registrasi/{portalId}", [PortalController::class, "get_portal_by_id"]);
    Route::get('/data-portal', [PortalController::class, 'get_data_portal']);
    Route::put("/portal/activate/{portalid}", [PortalController::class, 'activate_portal']);


    //registrasi
    Route::apiResource('registrasi', RegistrasiController::class);


    //tahun ajaran
    Route::apiResource('tahun-ajaran', TahunAjaranController::class);

    //users
    Route::apiResource('users', UsersController::class);
    Route::put('/users/reset-password/{userId}', [UsersController::class, 'reset_password']);

    //Report Kegiatan
    Route::apiResource("report-kegiatan", ReportKegiatanController::class);
    Route::put('handle-report/{report}', [ReportKegiatanController::class, 'handle_report']);

    //Registrasi Anggota
    Route::get('registrasi-anggota/{registrasi}', [RegistrasiAnggotaController::class, 'get_anggota_registrasi']);

    //Kelas
    Route::apiResource('kelas', KelasController::class);

    //Prodi
    Route::apiResource("prodi", ProdiController::class);

    //Kegiatan laporan
    Route::apiResource("kegiatan-laporan", KegiatanLaporanController::class);

    //logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::get('/file/{fileId}', [FileController::class, "view_file"]);


Route::post('/auth', [AuthController::class, 'auth']);
