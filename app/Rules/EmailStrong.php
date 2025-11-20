<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class EmailStrong implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
  

     public function passes($attribute, $value)
{
    // Verificar si el valor es una dirección de correo electrónico válida
    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // Verificar si el correo electrónico comienza con un punto
    if (strpos($value, '.') === 0) {
        return false;
    }

    // Verificar si hay tildes en las letras después del arroba
    list($user, $domain) = explode('@', $value);
    $user = str_replace(['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú'], '', $user);
    if ($user !== strstr($value, '@', true)) {
        return false;
    }

    // Verificar si el dominio del correo electrónico tiene registros MX
    if (!checkdnsrr($domain, 'MX')) {
        return false;
    }

    // Verificar si el dominio está en una lista negra (opcional)
    $blacklistedDomains = ['example.com', 'spamdomain.com'];
    if (in_array($domain, $blacklistedDomains)) {
        return false;
    }

    return true;
}


    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
