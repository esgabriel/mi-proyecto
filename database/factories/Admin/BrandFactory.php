<?php

namespace Database\Factories\Admin;

use App\Models\Admin\Brand;
use App\Models\Admin\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class BrandFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Brand::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $faker = \Faker\Factory::create();
        $company = Company::all()->random();
        return [
            'name' => $faker->text(15),
            'company_id' => $company->id
        ];
    }
}
