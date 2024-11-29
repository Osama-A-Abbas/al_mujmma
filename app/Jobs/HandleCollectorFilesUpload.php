<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Collector;
//use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class HandleCollectorFilesUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $collectorId; // Store only the collector ID
    protected $filePath;

    public function __construct($collectorId, $filePath)
    {
        $this->collectorId = $collectorId;
        $this->filePath = $filePath;
    }

    public function handle()
    {
        
    }
}

