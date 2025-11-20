<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\MailgunLogs;

class EloquentController extends Controller
{


    //

    public function index() {


$mailgunlogs = MailgunLogs::all('mailgun_request->event-data->event');
dd($mailgunlogs->toArray());

    }
}
