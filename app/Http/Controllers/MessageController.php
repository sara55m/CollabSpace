<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Http\Resources\MessageResource;
use Illuminate\Http\JsonResponse;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Messages\UpdateRequest;
use App\Models\Conversation;
use App\Http\Requests\Messages\IndexRequest;
use Illuminate\Support\Arr;
use App\Events\MessageDeleted;
use App\Events\MessageUpdated;
use App\Events\MessageSent;
use App\Http\Requests\Messages\StoreRequest;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function index(IndexRequest $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $messages = $conversation->messages()
            ->with(['sender:id,name,avatar', 'attachments'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->cursorPaginate($request->validated('per_page') ?? 30);

        return MessageResource::collection($messages)
            ->additional(['message' => __('messages.messages_retrieved')])
            ->response();
    }

    public function store(StoreRequest $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('sendMessage', $conversation);

        $user = $request->user();
        $storedPaths = [];

        try {
            $message = DB::transaction(function () use ($request, $conversation, $user, &$storedPaths) {
                $message = $conversation->messages()->create([
                    'user_id' => $user->id,
                    'body'    => $request->validated('body'),
                ]);

                foreach ($request->file('attachments', []) as $file) {
                    $path = $file->store(
                        "conversations/{$conversation->id}/messages/{$message->id}",
                        'local'
                    );

                    $storedPaths[] = $path;

                    $message->attachments()->create([
                        'path'      => $path,
                        'name'      => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'size'      => $file->getSize(),
                    ]);
                }

                // the sender has seen everything up to their own message
                $conversation->participants()->updateExistingPivot($user->id, [
                    'last_read_at' => $message->created_at,
                ]);

                $message->load(['sender:id,name,avatar', 'attachments']);

                broadcast(new MessageSent($conversation->participantIds(), [
                    'conversation_id' => $conversation->id,
                    'message'         => $this->broadcastPayload($message),
                ]))->toOthers();

                return $message;
            });
        } catch (\Throwable $e) {
            // the database rolled back, so cleanup storage
            Storage::disk('local')->delete($storedPaths);

            throw $e;
        }

        $message->load(['sender:id,name,avatar', 'attachments']);

        return (new MessageResource($message))
            ->additional(['message' => __('messages.message_sent')])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateRequest $request, Message $message): JsonResponse
    {
        Gate::authorize('update', $message);

        $body = $request->validated('body');

        // only mark as edited when something actually changed
        if ($body !== $message->body) {
            $message->body = $body;
            $message->edited_at = now();
            $message->save();

            $message->load(['sender:id,name,avatar', 'attachments']);

            //broadcast message updated event to notify all conversation participants
            broadcast(new MessageUpdated($message->conversation->participantIds(), [
                'conversation_id' => $message->conversation_id,
                'message'         => $this->broadcastPayload($message),
            ]))->toOthers();
        }

        return (new MessageResource($message))
            ->additional(['message' => __('messages.message_updated')])
            ->response();
    }

    public function destroy(Message $message): JsonResponse
    {
        Gate::authorize('delete', $message);

        $conversation=$message->conversation;

        DB::transaction(function () use ($message) {
            $message->attachments()->delete();
            $message->delete();
        });

        broadcast(new MessageDeleted($conversation->participantIds(), [
            'conversation_id' => $conversation->id,
            'message_id'      => $message->id,
        ]))->toOthers();

        return response()->json(['message' => __('messages.message_deleted')]);
    }


    private function broadcastPayload(Message $message): array
    {
        return Arr::except(
            (new MessageResource($message))->resolve(),
            ['is_mine', 'can_delete']
        );
    }

}
