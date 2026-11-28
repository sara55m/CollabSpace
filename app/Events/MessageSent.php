<?php

namespace App\Events;


class MessageSent extends ChatEvent
{

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
