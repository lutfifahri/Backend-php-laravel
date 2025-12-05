<?php

namespace App\Console\Commands;

use App\Models\Person;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\PopularPersonNotification;


class CheckLikesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'likes:check-popular';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check people with likes > 50 and send email to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threshold = 50;
        $people = Person::withCount(['likesReceived' => function ($q) {
            $q->where('type', 'like');
        }])->having('likes_received_count', '>', $threshold)->get();

        if ($people->isEmpty()) {
            $this->info('No popular people found.');
            return 0;
        }

        $adminEmail = config('mail.admin_email') ?? env('ADMIN_EMAIL');

        foreach ($people as $person) {
            Mail::to($adminEmail)->send(new PopularPersonNotification($person));
            $this->info("Sent notification for person {$person->id} to $adminEmail");
        }

        return 0;
    }
}
