<?php

namespace App\Jobs;

use App\Mail\UserWelcomeMail;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $password;
    protected $employeeId;

    public function __construct($user, $password, $employeeId)
    {
        $this->user = $user;
        $this->password = $password;
        $this->employeeId = $employeeId;
    }

    public function handle()
    {
        Mail::to($this->user->email)->send(new UserWelcomeMail(
            $this->user, 
            $this->password, 
            $this->employeeId
        ));
    }
}