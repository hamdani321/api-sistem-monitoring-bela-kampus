<?php


namespace App\Services;

use App\Models\FotoKegiatan;
use App\Models\ReportKegiatan;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageManagerInterface;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ReportKegiatanServices
{
    private ImageManagerInterface $manager;
    public function __construct()
    {
        $this->manager = ImageManager::usingDriver(Driver::class);
    }

    public function createReportKegiatan(array $dataReport)
    {
        DB::beginTransaction();
        try {

            $mahasiswa = Auth::user()->load('mahasiswa')['mahasiswa'];
            $reportKegiatan = ReportKegiatan::create([
                "id" => Str::uuid(),
                "registrasi_id" => $dataReport['registrasi_id'],
                "nim_mahasiswa" => $mahasiswa['nim'],
                "nama_pic" => $dataReport['nama_pic'],
                "nomor_hp_pic" => $dataReport['nomor_hp_pic'],
                "video" => $dataReport['video'],
                'deskripsi' => $dataReport['deskripsi']
            ]);

            $dataFoto = [];
            foreach ($dataReport['foto'] as $file) {

                $resultCompress = $this->compressImage($file);

                Storage::disk('public')->put("foto/" . $resultCompress['filename'], $resultCompress['image']);

                $dataFoto[] = [
                    "id" => Str::uuid(),
                    "report_kegiatan_id" => $reportKegiatan->id,
                    // 'path' => $value->store('foto'),
                    'path' => $resultCompress['filename'],
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            FotoKegiatan::insert($dataFoto);
            DB::commit();
            return response(['message' => "Berhasil input report kegiatan!", "data" => $reportKegiatan], Response::HTTP_CREATED);
        } catch (Exception $ex) {
            DB::rollBack();
            return response(['message' => "Ada masalah! : " . $ex->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    function handleReport(string $report, array $data)
    {
        $report = ReportKegiatan::find($report);
        if (!$report) {
            throw new HttpException(Response::HTTP_NOT_FOUND, "Data report tidak ditemukan!");
        }
        $report->status = $data['status'];
        $report->message = $data['message'];
        $report->save();
        return response([
            "message" => "Berhasil approve report kegiatan!",
            'data' => $report
        ], Response::HTTP_OK);
    }

    // public function rejectReport(string $reportId, string $message)
    // {
    //     $report = ReportKegiatan::find($reportId);
    //     if (!$report) {
    //         throw new HttpException(Response::HTTP_NOT_FOUND, "Data report tidak ditemukan!");
    //     }
    //     $report->message = $message;
    //     $report->status = ReportKegiatan::REJECT;
    //     $report->save();
    //     return response(['message' => "Berhasil reject report!", 'data' => $report], Response::HTTP_OK);
    // }

    function compressImage(UploadedFile $file)
    {
        $image = $this->manager->decodeSplFileInfo($file);
        $encoded = $image->encodeUsingFileExtension(
            'webp',
            quality: 75
        );
        $filename = uniqid() . ".webp";
        return [
            "image" => $encoded,
            "filename" => $filename
        ];
    }
}
