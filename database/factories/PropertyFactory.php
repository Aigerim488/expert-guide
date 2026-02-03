<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Property;
use App\Models\Realtor;

class PropertyFactory extends Factory
{
    protected $model = Property::class;
    public function definition()
    {
        $types = ['Квартира','Дом','Коммерческая','Участок'];
        $deals = ['Аренда','Продажа'];
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement($types),
            'deal' => $this->faker->randomElement($deals),
            'realtor_id' => Realtor::inRandomOrder()->first()->id ?? null,
            'city' => 'Бишкек',
            'address' => $this->faker->streetAddress,
            'price' => $this->faker->numberBetween(10000,7000000),
            'rooms' => $this->faker->numberBetween(1,5),
            'area' => $this->faker->numberBetween(20,300),
            'image' => null,
            'published' => true
        ];
    }
}
