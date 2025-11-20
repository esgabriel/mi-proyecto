<?php

namespace App\Jobs;

use App\Helpers\ImportCsvRegisterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessCsvImportRegisters implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data_register;
    protected $datasource_id;
    protected $company_id;
    protected $datasource_import_id;
    protected $is_last;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct( $data_register, $datasource_id, $company_id, $datasource_import_id, $is_last ) {
        $this->data_register = $data_register;
        $this->datasource_id = $datasource_id;
        $this->company_id = $company_id;
        $this->datasource_import_id = $datasource_import_id;
        $this->is_last = $is_last;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $importCsvServiceRegisters = new ImportCsvRegisterService(
            $this->data_register,
            $this->datasource_id,
            $this->company_id,
            $this->datasource_import_id,
            $this->is_last
        );

        $importCsvServiceRegisters->build();
    }
}
