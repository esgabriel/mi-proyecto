<?php

namespace Database\Factories\Admin;

use App\Models\Admin\DataSource;
use Illuminate\Database\Eloquent\Factories\Factory;

class DataSourceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = DataSource::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        /*$faker = \Faker\Factory::create();
        return [
            'name' => $faker->company ,
            'address' => $faker->address ,
            'city' => $faker->city,
            'zip_code' => $faker->postcode,
        ];*/
    }
}
