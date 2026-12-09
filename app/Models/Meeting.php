<?php

namespace App\Models;

use App\Enums\MeetingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meeting extends Model
{
    protected $fillable = ['project_id','organizer_id', 'title', 'starts_at','duration_minutes', 'note', 'status', 'join_url', 'recording_path', 'summary'];

    protected function casts()
    {
        return [
            'starts_at'=>'datetime',
            'ends_at'=>'datetime',
            'status'=>MeetingStatus::class,
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class,'organizer_id');
    }

    public function guests(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
        ->using(MeetingParticipant::class)
        ->withPivot('response')
        ->withTimestamps();
    }

    //calculate the ending time
    protected static function booted(): void
    {
        static::saving(function (Meeting $meeting) {
            $meeting->ends_at = $meeting->starts_at->copy()->addMinutes($meeting->duration_minutes);
        });
    }
}
