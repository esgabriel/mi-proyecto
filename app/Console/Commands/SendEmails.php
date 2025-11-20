<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\EmailCampaignSendEmail;
use App\Models\Admin\EmailCampaignEmail;
use DB;

class SendEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:sendEmails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envio de correos que se encuentren en cola';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $emails_send = DB::table('email_campaign_emails')
                    ->select('id','date_time_send','status')
                    ->get();

        foreach ($emails_send as $email){
           if($email->status === 'enqueue'){
            if( $email->date_time_send <= date('Y-m-d H:i:s') ){
                EmailCampaignSendEmail::dispatch($email->id);
                $this->info('OK');
               }
           }
        }

    }
}
