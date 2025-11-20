<?php

namespace App\Jobs;

use App\Helpers\ImportCsvService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessCsvImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $fields;
    protected $datasource_import_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($datasource_import_id, $fields) {
        $this->fields = $fields;
        $this->datasource_import_id = $datasource_import_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $importCsvService = new ImportCsvService($this->datasource_import_id, $this->fields);
        $importCsvService->build();
    }
}
