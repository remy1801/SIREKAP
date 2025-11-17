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
        'role_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // User membuat banyak meeting
    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'created_by');
    }

    // User memiliki banyak kehadiran
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // File undangan yang dihasilkan user
    public function generatedInvitations()
    {
        return $this->hasMany(MeetingInvitationFile::class, 'generated_by');
    }

    // File notulen, dokumen, laporan yang diupload user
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

    public function getAuthIdentifierName()
    {
        return 'nip';
    }

    public function role()
    {
    return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'admin';
    }

    public function isUser(): bool
    {
    return $this->role && $this->role->name === 'user';
    }


}
