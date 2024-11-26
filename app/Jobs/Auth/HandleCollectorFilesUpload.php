<?php

namespace App\Jobs\Auth;

use App\Models\User;
use App\Models\Collector;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class HandleCollectorFilesUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $identification_card_document;
    protected $work_prove_document;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, $identification_card_document, $work_prove_document)
    {
        $this->user = $user;
        $this->identification_card_document = $identification_card_document;
        $this->work_prove_document = $work_prove_document;
    }


    /**
     * Execute the job.
     */
    public function handle()
    {
        // Save the paths and branch in the database
        $this->user->collector->identification_card_document = $this->identification_card_document;
        $this->user->collector->work_prove_document = $this->work_prove_document;
        $this->user->collector->save();
    }
}
