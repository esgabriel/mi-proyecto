<?php

namespace App\Helpers;

class FilesUtilsServices {
    public static function s3_generate_uri($file_name){
        if( $file_name !== null  ) {
            try{
                $file_key = env( 'AWS_ENV_FOLDER', 'development' ) . '/' . $file_name;
                if ( \Storage::cloud()->exists( $file_key ) ) {
                    return \Storage::cloud()->url( $file_key );
                    /*  return \Storage::cloud()->temporaryUrl(
                          $file_key , Carbon::now()->addMinutes($time_temporary)
                      );*/
                }
            } catch ( \Exception $exception ) {
                return 'https://place-hold.it/200x200';
            }
        }
        return 'https://place-hold.it/200x200';
    }

    public static function s3_save_file($file, $name, $file_type = 'image'){

        /*if($file === 'image')
            $file_data = Image::make($file)->widen(540)->stream();
        else*/
        $file_data = \File::get($file);

        $extension = $file->getClientOriginalExtension();
        $name = $name.'.'.$extension;
        \Storage::cloud()->put(env('AWS_ENV_FOLDER', 'development').'/'.$name, $file_data,'public');
        return $name;
    }

    public static function s3_remove_file($name){
        try{
            if(\Storage::cloud()->exists(env('AWS_ENV_FOLDER', 'development').'/'.$name))
                \Storage::cloud()->delete(env('AWS_ENV_FOLDER', 'development').'/'.$name);
        } catch (\Exception $exception ) {

        }

        return false;
    }
}
