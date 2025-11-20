<?php

namespace App\Helpers\Emails;
class MailgunClient {
    protected $mgClient;
    protected  function __construct($key) {
        $this->mgClient = \Mailgun\Mailgun::create($key);
    }

}
