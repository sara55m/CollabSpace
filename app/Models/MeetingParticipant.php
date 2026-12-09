<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use App\Enums\MeetingResponse;

class MeetingParticipant extends Pivot
{
    protected $table='meeting_user';

    protected $fillable=['meeting_id','user_id','response'];

    protected function casts(){
        return [
            'response'=>MeetingResponse::class,
        ];
    }
}
