<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Realtor;
use App\Models\Property;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Сначала создаём риелторов
        Realtor::factory()->count(5)->create();

        // Затем создаём объекты недвижимости через PropertySeeder
        $this->call(PropertySeeder::class);

        // Если нужны дополнительные случайные объекты:
        // Property::factory()->count(30)->create();
        $this->call(PropertiesSeeder::class);

    }
}
