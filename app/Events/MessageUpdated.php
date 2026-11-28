<?php

namespace App\Events;


class MessageUpdated extends ChatEvent
{

    public function broadcastAs(): string
    {
        return 'message.updated';
    }
}
