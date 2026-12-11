<?php

namespace App\Events;

class MeetingSummaryReady extends ChatEvent
{
    public function broadcastAs(): string
    {
        return 'meeting.summary_ready';
    }
}
