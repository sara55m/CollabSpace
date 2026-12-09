<?php

namespace App\Enums;

enum MeetingResponse:string
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case DECLINED = 'declined';
}
