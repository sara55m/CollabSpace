<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingTranscriptResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'meeting_id' => $this->id,
            'status'     => $this->processing_status->value,
            'label'      => $this->processing_status->label(),
            'summary'    => $this->summary,
            'key_points' => $this->key_points ?? [],

            'segments' => TranscriptSegmentResource::collection(
                $this->whenLoaded('transcriptSegments')
            ),

            'error'      => $this->when(
                $request->user()->id === $this->organizer_id,
                $this->processing_error
            ),
            // Only the organizer sees the technical error text. Guests don't need it.
        ];
    }
}
