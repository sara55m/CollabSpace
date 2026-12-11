<?php

namespace App\Http\Controllers;

use App\Http\Requests\Meetings\StoreRequest;
use App\Models\Meeting;
use Illuminate\Support\Facades\DB;
use App\Enums\MeetingResponse;
use App\Events\MeetingInvited;
use Carbon\Carbon;
use App\Http\Resources\MeetingResource;
use App\Http\Requests\Meetings\CalendarRequest;

class MeetingController extends Controller
{
    public function store(StoreRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        $startsAt = Carbon::parse($validated['starts_at'])->utc();

        $meeting = DB::transaction(function () use ($validated, $user, $startsAt) {
            $meeting = Meeting::create([
                'project_id' => $validated['project_id'],
                'organizer_id' => $user->id,
                'title' => $validated['title'],
                'starts_at' => $startsAt,
                'duration_minutes' => $validated['duration_minutes'],
                'note' => $validated['note'],
                'join_url'=>$validated['join_url'],
            ]);

            $guests = collect($validated['guest_ids'] ?? [])
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->mapWithKeys(fn ($id) => [$id => ['response' => MeetingResponse::PENDING->value]])
                ->put($user->id, ['response' => MeetingResponse::ACCEPTED->value]);

            $meeting->guests()->attach($guests->all());

            return $meeting;
        });

        $meeting->refresh();

        $meeting->load(['organizer:id,name,avatar', 'guests:id,name,avatar', 'project:id,name']);

        //notify guests
        $guestIds=$meeting->guests->pluck('id')
        ->reject(fn($id) => $id === $user->id)
        ->values()
        ->all();

        broadcast(new MeetingInvited($guestIds, [
            'meeting'=>new MeetingResource($meeting),
        ]))->toOthers();

        return response()->json([
            'message' => __('messages.meeting_created'),
            'meeting' => new MeetingResource($meeting),
        ], 201);
    }

    public function calendar(CalendarRequest $request)
    {
        $user = $request->user();
        $from = Carbon::parse($request->from)->startOfDay();
        $to   = Carbon::parse($request->to)->endOfDay();

        $meetings = Meeting::query()
            ->where(function ($q) use ($user) {
                $q->where('organizer_id', $user->id)
                ->orWhereHas('guests', fn ($g) => $g->where('users.id', $user->id));
            })
            ->where('starts_at', '<=', $to)
            ->where('ends_at', '>=', $from)
            ->with('guests:id,name,avatar')
            ->withCount('guests')
            ->orderBy('starts_at')
            ->get();

        return MeetingResource::collection($meetings);
    }
}
