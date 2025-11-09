<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getAuthIdentifierName()
    {
        return 'nip';
    }

    // 🔹 Relasi-relasi model
    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function generatedInvitations()
    {
        return $this->hasMany(MeetingInvitationFile::class, 'generated_by');
    }

    public function uploadedMinutes()
    {
        return $this->hasMany(Minute::class, 'uploaded_by');
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(MeetingDocument::class, 'uploaded_by');
    }

    public function generatedReports()
    {
        return $this->hasMany(MeetingReport::class, 'generated_by');
    }
}
