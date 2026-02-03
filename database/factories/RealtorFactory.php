<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Realtor;

class RealtorFactory extends Factory
{
    protected $model = Realtor::class;
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'phone' => $this->faker->phoneNumber,
            'agency' => $this->faker->company,
            'email' => $this->faker->safeEmail,
            'avatar' => null,
            'about' => $this->faker->sentence(10),
        ];
    }
}
