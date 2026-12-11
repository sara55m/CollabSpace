<?php

namespace App\Enums;

enum MeetingProcessingStatus:string
{
    case None         = 'none';
    case Pending      = 'pending';
    case Transcribing = 'transcribing';
    case Summarizing  = 'summarizing';
    case Ready        = 'ready';
    case Failed       = 'failed';

    public function isFinished(): bool
    {
        return in_array($this, [self::Ready, self::Failed]);
    }

    public function isProcessing(): bool
    {
        return in_array($this, [self::Pending, self::Transcribing, self::Summarizing]);
    }

    public function label(): string
    {
        return __('messages.processing_status.' . $this->value);
    }
}
