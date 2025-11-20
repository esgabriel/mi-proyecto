<?php
namespace App\Helpers;
class Utils {

    public static function get_str_type_campaign($type) {
        $arrTypes = array(
            1 => 'Programado',
            2 => 'Automatico',
            3 => 'Trigger',
            4 => 'Manual'
        );

        return $arrTypes[$type];
    }
    public static function get_str_status_campaign( $status ) {
        $arr = array(
            'enable' => 'Activado' ,
            'disable' => 'Desactivado' ,
            'draft' => 'Borrador'
        );

        return $arr[$status];
    }

    public static function get_str_status_email( $status ) {
        $arr = array(
            'send' => 'Enviado' ,
            'fail' => 'Error' ,
            'enqueue' => 'En cola'
        );
        return $arr[$status];
    }

    public static function get_status_number( $status ) {
        $arr = array(
            0 => 'Enqueue',
            1 => 'Processing',
            2 => 'Success',
            3 => 'Error',
        );
        return $arr[$status];
    }

    public static function get_str_email_event($status){
        $arr = array(
            'send' => 'Enviado' ,
            'delivered' => 'Error' ,
            'opened' => 'Abierto',
            'clicked' => 'Click',
            'failed' => 'Failed',
            'unsubscribed' => 'Desuscrito',
            'complained' => 'Spam',
            'enqueue' => 'En cola'

        );
        return $arr[$status];
    }

    public static function array_group_by($array, $key) {
        $return = array();
        foreach($array as $val) {
            $return[$val[$key]][] = $val;
        }
        return $return;
    }

}
