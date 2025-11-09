<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingInvitationFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id',
        'file_path',
        'generated_by',
        'generated_at',
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
