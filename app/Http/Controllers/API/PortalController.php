<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortalRequest;
use App\Models\Mahasiswa;
use App\Models\Portal;
use App\Services\PortalServices;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function __construct(public PortalServices $portalService) {}

    public function index()
    {

        return $this->portalService->getAktifPortal();
    }

    public function get_data_portal(Request $request)
    {
        $portal = Portal::with(['tahun_ajaran'])->get();
        return response([
            'message' => "data ditemukan",
            'data' => $portal
        ]);
    }

    public function download_excel(Request $request)
    {
        $request->validate(['status' => ['required', 'in:Sudah Registrasi,Belum Registrasi']]);
        $filters = [
            'kode_kelas' => $request->query("kode_kelas"),
            'kode_prodi' => $request->query("kode_prodi"),
            'status' => $request->query("status"),
            'portal_id' => $request->query("portal_id")
        ];
        return $this->portalService->downloadExcel($filters);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PortalRequest $request)
    {
        return $this->portalService->createPortal($request->validated());
    }

    // public function registrasi_portal(RegistrasiPortalRequest $request) {}

    public function activate_portal(string $portalId)
    {
        return $this->portalService->activatePortal($portalId);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // return response(['data' => "dklfjakl"]);
        return $this->portalService->findPortal($id);
    }

    public function get_portal_by_id(string $portalId)
    {
        return $this->portalService->getPortalById($portalId);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
