<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminVideo extends Model
{
    use SoftDeletes;

    protected $table = 'admin_videos';

    protected $fillable = [
        'subtes',
        'judul_video',
        'iframe'
    ];

    public function getKodeAttribute()
    {
        return $this->id . '-VID';
    }

    public function usersWhoWatched()
    {
        return $this->belongsToMany(User::class, 'video_user');
    }


    public function isWatchedBy($userId)
    {
        return $this->usersWhoWatched()->where('user_id', $userId)->exists();
    }
}
