<?php

namespace Database\Factories\Admin;


use App\Models\Admin\Brand;
use App\Models\Admin\Company;
use App\Models\Admin\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Branch::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $faker = \Faker\Factory::create();
        $company_id = 1; //Company::all()->random();
        $brand = Brand::where('company_id',$company_id)->inRandomOrder()->first();
        return [
            'name' => $faker->text('15'),
            'brand_id' => $brand->id,
            'company_id' => $company_id
        ];
    }
}
