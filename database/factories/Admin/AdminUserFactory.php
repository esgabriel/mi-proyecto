<?php

namespace Database\Factories\Admin;


use App\Models\Admin\AdminUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AdminUserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AdminUser::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => 'Administrador',
            'email' => 'admin@demo.com',
            'password' => '$2y$12$ukn3Ry7/wKP.nKrh6Cm4B.5h2TbN7TnMz9E2Lsn.t5v/vUSn59.Xi', // 12345678
            'remember_token' => Str::random(10),
        ];
    }
}
