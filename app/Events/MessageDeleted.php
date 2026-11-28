<?php

namespace App\Events;


class MessageDeleted extends ChatEvent
{

    public function broadcastAs(): string
    {
        return 'message.deleted';
    }
}
