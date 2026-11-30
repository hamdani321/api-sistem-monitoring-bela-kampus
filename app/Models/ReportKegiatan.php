<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('report_kegiatan', 'id', 'string', false)]
#[Fillable(['id', 'registrasi_id', 'nim_mahasiswa', 'nama_pic', 'nomor_hp_pic', 'foto', 'video', 'deskripsi', 'status', 'message', 'created_at', 'updated_at'])]
class ReportKegiatan extends Model
{

    public const string REVIEW = "REVIEW";
    public const string APPROVE = "APPROVE";
    public const string REJECT = "REJECT";

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'nim', 'nim_mahasiswa');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoKegiatan::class, 'report_kegiatan_id', 'id');
    }
}
