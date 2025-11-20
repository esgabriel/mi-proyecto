<?php
namespace App\Helpers;

class InputFieldsHelper {
    public static function getInputFieldNameString( $key ) {
        $array = self::getInputFieldsArray();
        return $array[ $key ] ?? 'null';
    }

    public static function getInputFieldsArray() {
        return [
            'text' => 'Texto',
            'number' => 'Número',
            'date' => 'Fecha',
            'rating' => 'Calificación',
            'select' => 'Selección',
            'boolean' => 'Booleano'
        ];
    }

    public static function getInputFieldsKeyArray(){
        return array_keys( self::getInputFieldsArray() );
    }

    public static function convertOptionsToJson($data) {
        $separator = "\n";
        $separate = explode($separator, $data);
        $options = array();

        foreach ($separate as $s){
            $limiter = ":";
            $option = explode($limiter, $s);

            $options[$option[0]] = $option[1];
        };

        $value = array("values" => $options);

        return json_encode($value);
    }

    public static function convertJsonToString($data) {
        $options = json_decode($data);
        $options = $options->values;
        $string = '';

        foreach ($options as $key => $value){
            $string .= $key.':'.$value;
            $string .= "\n";
        }

        return $string;
    }
}
