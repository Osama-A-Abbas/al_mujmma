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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HandleCollectorFilesUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $collector;
    protected $identification_card_document;
    protected $work_prove_document;

    /**
     * Create a new job instance.
     */
    public function __construct(Collector $collector, $identification_card_document, $work_prove_document)
    {
        $this->collector = $collector;
        $this->identification_card_document = $identification_card_document;
        $this->work_prove_document = $work_prove_document;
    }

//     public $timeout = 120; // 2 minutes

//     public function retryUntil()
// {
//     return now()->addMinutes(10); // Retry for 10 minutes
// }
    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            $idCardPath = $this->storeFile($this->identification_card_document, 'Collector/identification_cards');
            $workProvePath = $this->storeFile($this->work_prove_document, 'Collector/work_prove_documents');
        } catch (\Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage());
            // Optionally retry or take corrective action
        }

        // Update paths in the database
        $this->collector->identification_card_document = $idCardPath;
        $this->collector->work_prove_document = $workProvePath;
        $this->collector->save();
    }

    private function storeFile($file, $path)
    {
        return $file->store($path, 'local');
    }

}
