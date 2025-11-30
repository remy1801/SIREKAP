<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'audience',
        'penandatangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'audience' => 'array',
    ];

    // Pembuat rapat (user)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Peserta rapat (attendance)
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // File undangan
    public function invitationFile()
    {
        return $this->hasOne(MeetingInvitationFile::class);
    }

    // Link kehadiran
    public function attendanceLink()
    {
        return $this->hasOne(AttendanceLink::class);
    }

    // Notulen rapat
    public function minutes()
    {
        return $this->hasOne(Minute::class);
    }

    // Dokumen tambahan rapat
    public function documents()
    {
        return $this->hasMany(MeetingDocument::class);
    }

    // Laporan hasil rapat
    public function report()
    {
        return $this->hasOne(MeetingReport::class);
    }

    public function photos()
    {
        return $this->hasMany(MeetingPhoto::class);
    }

}
