<?php

namespace App\Jobs;

use App\Enums\MeetingProcessingStatus;
use App\Events\MeetingSummaryReady;
use App\Events\MeetingProcessingFailed;
use App\Models\Meeting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProcessMeetingRecording implements ShouldQueue
{
    use Queueable;

    public $timeout = 600;

    public $tries=1;

    /**
     * Create a new job instance.
     */
    public function __construct(public Meeting $meeting)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //extract groq api key
        $key = config('services.groq.api_key');

        try{
            //update processing status
            $this->meeting->update(['processing_status'=>MeetingProcessingStatus::Transcribing]);

            //extract file from local storage
            $file=Storage::disk('local')->path($this->meeting->recording_path);

            //1-Transcribe(speech to text)

            $res = Http::withToken($key)
                // Adds the header "Authorization: Bearer <key>".

                ->timeout(300)
                // Wait up to 5 minutes for Groq to answer (the default is 30 seconds).

                ->attach('file', fopen($file, 'r'), basename($file))
                // Sends the audio as a multipart file upload named "file":
                // fopen opens it for reading, basename gives it a filename.

                ->post('https://api.groq.com/openai/v1/audio/transcriptions', [
                    'model' => config('services.groq.transcription_model'),
                    // The speech-to-text model.

                    'response_format' => 'verbose_json',
                    // Asks for timestamped segments, not just plain text.
                ])
                ->throw()
                // If the API returns 4xx/5xx, throw an exception so our catch block runs.
                // Without it, an error response would be treated as success.

                ->json();
                // Decode the JSON response into a PHP array.

                //delete old segments to avoid duplicates
                $this->meeting->transcriptSegments()->delete();

                foreach($res['segments'] as $segment){
                    $this->meeting->transcriptSegments()->create([
                        'start_ms'=>(int)$segment['start']*1000,//seconds to milliseconds
                        'end_ms'=>(int)$segment['end']*1000,
                        'text'=>trim($segment['text']),
                    ]);
                }

                //2-Summarize(summary and key points)

                $this->meeting->update(['processing_status'=>MeetingProcessingStatus::Summarizing]);

                //extract the text only from transcript segments to make summary and key points
                $transcript=$this->meeting->transcriptSegments()->orderBy('start_ms')->pluck('text')->implode(' ');

                $chat = Http::withToken($key)
                ->timeout(120)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => config('services.groq.summary_model'),
                    // The language model that writes the summary.

                    'response_format' => ['type' => 'json_object'],
                    // Forces valid JSON output, which makes parsing safe.

                    'messages' => [
                        ['role' => 'system', 'content' => 'You summarize meeting transcripts. Reply with JSON only: {"summary": string, "key_points": string[]}. Use the same language as the transcript. Do not invent facts.'],
                        // The instructions: output shape, language, and no made-up facts.

                        ['role' => 'user', 'content' => $transcript],
                        // The actual text to summarize.
                    ],
                ])
                ->throw()
                ->json('choices.0.message.content');
                // json('a.b.c') digs into the response and returns just the model's reply
                // (a JSON string).

                $data=json_decode($chat,true);

                $this->meeting->update([
                    'summary'=>$data['summary'] ?? null,
                    'key_points'=>$data['key_points'] ?? [],
                    'processing_status'=>MeetingProcessingStatus::Ready,
                ]);

                //3-Notify users
                $userIds = $this->meeting->guests()->pluck('users.id')
                    ->push($this->meeting->organizer_id)
                    ->unique()
                    ->values()
                    ->all();

                broadcast(new MeetingSummaryReady($userIds, [
                    'meeting_id' => $this->meeting->id,
                    'status'     => MeetingProcessingStatus::Ready->value,
                ]));
        }catch (\Throwable $e) {
            $this->meeting->update([
                'processing_status' => MeetingProcessingStatus::Failed,
                'processing_error'  => substr($e->getMessage(), 0, 500),
            ]);

            //notify the meeting organizer
            broadcast(new MeetingProcessingFailed([$this->meeting->organizer_id], [
                'meeting_id' => $this->meeting->id,
                'status'     => MeetingProcessingStatus::Failed->value,
            ]));

            report($e);
        }
    }
}
