<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\JobAction;
use Illuminate\Console\Command;
use App\Models\SendNotification;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;


class OnDaySendNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:on-day-send-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $jobs = JobAction::where('action', '3')->get();
        foreach ($jobs as $job) {
            $completionDate = Carbon::parse($job->jobposting->job_date);
            // Log::info($completionDate);

            NotificationService::sendNotification($job->jobposting->id, $job->freelancer_id, "Have you arrived at work...?", $completionDate);
            $today = Carbon::now()->toDateString();
            if ($today == $completionDate) {
                // Log::info('here save this data');
                SendNotification::create([
                    'job_post_id' => $$job->jobposting->id,
                    'recipient_id' => $job->freelancer_id,
                    'message' => "Have you arrived at work...?",
                    'send_date' => $completionDate,
                ]);
            }
        }
        $next_job = SendNotification::where('status', '1')->get();
        foreach ($next_job as $job) {
            Log::info('status 111111111');
            Log::info($job);
            // NotificationService::sendNotification($job->jobposting->id, $job->freelancer_id, "Have you arrived at work...?", $completionDate);
        }
    }
}
