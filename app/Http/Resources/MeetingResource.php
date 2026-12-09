<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'project' => $this->whenLoaded('project', fn () => $this->project ? [
                'id'   => $this->project->id,
                'name' => $this->project->name,
            ] : null),
            'organizer' => $this->whenLoaded('organizer', fn () => $this->organizer ? [
                'id'     => $this->organizer->id,
                'name'   => $this->organizer->name,
                'avatar' => $this->organizer->avatar,
            ] : null),
            'title'=>$this->title,
            'starts_at'=>$this->starts_at->toIso8601String(),
            'duration_minutes'=>$this->duration_minutes,
            'note'=>$this->note,
            'status'           => $this->status->value,
            'join_url'         => $this->join_url,
            'guests' => $this->whenLoaded('guests', fn () => $this->guests->map(fn ($user) => [
                'id'       => $user->id,
                'name'     => $user->name,
                'avatar'   => $user->avatar,
                'response' => $user->pivot->response,
            ])->values()),

            'guests_count' => $this->whenCounted('guests_count'),
        ];
    }
}
