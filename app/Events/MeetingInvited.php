<?php

namespace App\Events;


class MeetingInvited extends ChatEvent
{

    public function broadcastAs(): string
    {
        return 'meeting.invited';
    }
}
