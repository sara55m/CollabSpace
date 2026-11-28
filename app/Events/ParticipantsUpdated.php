<?php

namespace App\Events;


class ParticipantsUpdated extends ChatEvent
{
    public function broadcastAs(): string
    {
        return 'conversation.participants_updated';
    }
}
