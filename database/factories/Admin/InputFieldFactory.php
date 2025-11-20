<?php

namespace Database\Factories\Admin;

use App\Models\Admin\Company;
use App\Models\Admin\InputField;
use Illuminate\Database\Eloquent\Factories\Factory;

class InputFieldFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = InputField::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $faker = \Faker\Factory::create();
        return [
            'name' => 'field_' . $faker->randomNumber( 5 ) ,
            'id_field' => 'field_' . $faker->randomNumber( 5 ) ,
            'label' => $faker->words(1, true) ,
            'type' => $faker->randomElement(['select', 'integer', 'text', 'rate']) ,
            'company_id' => Company::all()->random()->id
        ];
    }
}
