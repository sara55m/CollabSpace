<?php

namespace App\Events;

class MeetingProcessingFailed extends ChatEvent
{
    public function broadcastAs(): string
    {
        return 'meeting.processing_failed';
    }
}
