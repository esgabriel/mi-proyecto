<?php
namespace App\Helpers\TypeForm;
class Client
{
    protected $client;
    protected $acces_token;

    protected function __construct($acces_token)
    {
        $this->acces_token = $acces_token;
        $this->client = new \GuzzleHttp\Client(
            array(
                'base_url' => 'https://api.typeform.com/v1/',
            )
        );
    }

    protected  function request_get($url, $qry = '') {
        $url = $url."?key=".$this->acces_token;
        if($qry != ''){
            $url.="&{$qry}";
        }
        $request = $this->client->createRequest('GET', $url );
        $response = $this->client->send($request);

        return $response->json();
    }
}
