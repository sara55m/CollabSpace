<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Enums\MeetingProcessingStatus;
use App\Jobs\ProcessMeetingRecording;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\MeetingTranscriptResource;

class MeetingRecordingController extends Controller
{
    public function store(Request $request,Meeting $meeting)
    {
        abort_unless($meeting->organizer_id===$request->user()->id,'403', __('messages.only_organizer_can_upload'));

        $request->validate([
            'recording' => ['required', 'file', 'mimes:mp3,mp4,m4a,wav,webm,mpeg', 'max:25000'],
        ]);

        $path=$request->file('recording')->store("meetings/{$meeting->id}",'local');

        try{
            DB::transaction(function () use ($meeting,$path) {
                //lock meeting row to avoid concurrent uploads
                $locked=Meeting::lockForUpdate()->findOrFail($meeting->id);

                //avoid conflict with previous uploads being processed
                abort_if($locked->processing_status->isProcessing(),'409',__("meeting_already_being_processed"));

                $meeting->update([
                    'recording_path'    => $path,
                    'processing_status' => MeetingProcessingStatus::Pending,
                    'processing_error'  => null,
                ]);

                //dispatch the processing job
                ProcessMeetingRecording::dispatch($meeting);

            });
        }catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return response()->json([
            'message' => __('messages.recording_uploaded'),
        ], 202);
    }

    public function transcript(Request $request,Meeting $meeting,)
    {
        $user=$request->user()->id;
        $isParticipant=$user === $meeting->organizer_id || $meeting->guests()->where('users.id',$user)->exists();

        abort_unless($isParticipant,'403', __('messages.not_meeting_participant'));

        $segments = $meeting->transcriptSegments()
            ->orderBy('start_ms')
            ->when($request->filled('search'), fn ($q) =>
                $q->where('text', 'like', '%' . $request->string('search') . '%')
            )
            ->get();

        $meeting->setRelation('transcriptSegments', $segments);

        return new MeetingTranscriptResource($meeting);
    }
}
