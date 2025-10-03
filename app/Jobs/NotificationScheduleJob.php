<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Controllers\NotificationController1;

class NotificationScheduleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $title;
    protected $body;
    protected $key;

    /**
     * Create a new job instance.
     */
    public function __construct($title, $body, $key)
    {
        $this->title = $title;
        $this->body = $body;
        $this->key = $key;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $notificationController = new NotificationController1();
        $notificationController->notify($this->title, $this->body, $this->key);
    }
}
