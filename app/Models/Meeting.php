<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_surat',
        'judul',
        'sifat',
        'lampiran',
        'tempat',
        'tanggal',
        'waktu_mulai',
        'created_by',
    ];

    // Relasi ke User (pembuat rapat)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke Attendance (peserta)
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    // Relasi ke file undangan
    public function invitationFile(): HasOne
    {
        return $this->hasOne(MeetingInvitationFile::class);
    }

    // Relasi ke link kehadiran
    public function attendanceLink(): HasOne
    {
        return $this->hasOne(AttendanceLink::class);
    }

    // Relasi ke notulen
    public function minute(): HasOne
    {
        return $this->hasOne(Minute::class);
    }

    // Relasi ke dokumen rapat
    public function documents(): HasMany
    {
        return $this->hasMany(MeetingDocument::class);
    }

    // Relasi ke laporan rapat
    public function report(): HasOne
    {
        return $this->hasOne(MeetingReport::class);
    }
}
