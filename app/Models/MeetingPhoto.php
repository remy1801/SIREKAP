<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingPhoto extends Model
{
    protected $fillable = [
        'meeting_id',
        'filename',
        'uploaded_by'
    ];

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->filename);
    }
    
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}
