<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\JobAction;
use Illuminate\Console\Command;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class NextDaySendNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:next-day-send-notifications';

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
        //
        $jobs = jobAction::where('action', 4)->get();
        foreach ($jobs as $job) {
            $completionDate = Carbon::parse($job->jobposting->job_date);
            // Log::info('database date');
            // Log::info($completionDate);
            $feedbackDate = $completionDate->addDay(1);
            // Log::info('adding date');
            // Log::info($feedbackDate);
            $today = Carbon::now()->toDateString();
            if ($today == $feedbackDate) {
                NotificationService::sendNotification($job->jobposting->id, $job->jobposting->employer_id, "Please provide feedback for the job", $feedbackDate);
                NotificationService::sendNotification($job->jobposting->id, $job->freelancer_id, "Please provide feedback for the job", $feedbackDate);
            }
        }
    }
}
