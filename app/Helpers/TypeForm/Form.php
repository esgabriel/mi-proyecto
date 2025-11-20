<?php
namespace App\Helpers\TypeForm;
class Form
{
    protected static $acces_token;
    public function __construct($acces_token)
    {
        self::$acces_token = $acces_token;
    }

    public function lists(){

        $client = self::getClient('https://api.typeform.com/');

        $url = "forms";
        $response = $client->request('GET',$url);
        return json_decode($response->getBody(), true);
    }

    public function get($id_form){
        $client = self::getClient('https://api.typeform.com/');
        $url = "forms/{$id_form}";
        $response = $client->request('GET',$url);
        return json_decode($response->getBody(), true);
    }

    protected function getClient($uri){
        return new \GuzzleHttp\Client(
            array(
                'base_uri'=> $uri,
                'headers' => ['Authorization' => 'bearer ' . self::$acces_token]
            )
        );
    }
}
