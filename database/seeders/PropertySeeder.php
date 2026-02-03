<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\Realtor;

class PropertySeeder extends Seeder
{
    public function run()
    {
        $realtors = Realtor::all();

        $properties = [
            // ===== ПРОДАЖА: Квартиры =====
            [
                'title' => '3-комнатная квартира в центре',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Токтогула 123',
                'price' => 85000,
                'rooms' => 3,
                'floor' => 5,
                'total_floors' => 10,
                'area' => 85,
                'living_area' => 60,
                'kitchen_area' => 12,
                'main_image' => 'properties/flat1.jpg',
                'description' => 'Современная квартира с видом на город.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '2-комнатная квартира у парка',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Чуй 45',
                'price' => 65000,
                'rooms' => 2,
                'floor' => 3,
                'total_floors' => 9,
                'area' => 65,
                'living_area' => 45,
                'kitchen_area' => 10,
                'main_image' => 'properties/flat2.jpg',
                'description' => 'Уютная квартира рядом с парком.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '1-комнатная квартира на 8 этаже',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Московская 78',
                'price' => 40000,
                'rooms' => 1,
                'floor' => 8,
                'total_floors' => 10,
                'area' => 45,
                'living_area' => 30,
                'kitchen_area' => 8,
                'main_image' => 'properties/flat3.jpg',
                'description' => 'Отличная квартира для инвестиций.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            // Добавляем ещё 7 квартир
            [
                'title' => '4-комнатная квартира с ремонтом',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Киевская 12',
                'price' => 95000,
                'rooms' => 4,
                'floor' => 6,
                'total_floors' => 12,
                'area' => 100,
                'living_area' => 70,
                'kitchen_area' => 15,
                'main_image' => 'properties/flat4.jpg',
                'description' => 'Просторная квартира с дизайнерским ремонтом.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => 'Студия в новом ЖК',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Фрунзе 30',
                'price' => 35000,
                'rooms' => 1,
                'floor' => 2,
                'total_floors' => 9,
                'area' => 35,
                'living_area' => 25,
                'kitchen_area' => 6,
                'main_image' => 'properties/flat5.jpg',
                'description' => 'Идеальная студия для молодой семьи.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '2-комнатная квартира с мебелью',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Панфилова 56',
                'price' => 60000,
                'rooms' => 2,
                'floor' => 4,
                'total_floors' => 9,
                'area' => 60,
                'living_area' => 40,
                'kitchen_area' => 10,
                'main_image' => 'properties/flat6.jpg',
                'description' => 'Квартира полностью готова к проживанию.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '3-комнатная квартира с балконом',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Жибек Жолу 90',
                'price' => 80000,
                'rooms' => 3,
                'floor' => 5,
                'total_floors' => 10,
                'area' => 80,
                'living_area' => 60,
                'kitchen_area' => 12,
                'main_image' => 'properties/flat7.jpg',
                'description' => 'Квартира с прекрасным видом из окна.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '1-комнатная квартира в новом доме',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Манаса 22',
                'price' => 42000,
                'rooms' => 1,
                'floor' => 3,
                'total_floors' => 9,
                'area' => 42,
                'living_area' => 28,
                'kitchen_area' => 8,
                'main_image' => 'properties/flat8.jpg',
                'description' => 'Современная квартира с парковкой.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => '2-комнатная квартира возле метро',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Чуй 110',
                'price' => 63000,
                'rooms' => 2,
                'floor' => 6,
                'total_floors' => 12,
                'area' => 62,
                'living_area' => 42,
                'kitchen_area' => 12,
                'main_image' => 'properties/flat9.jpg',
                'description' => 'Удобная квартира для семьи.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => 'Студия в центре города',
                'type' => 'Квартира',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Токтогула 50',
                'price' => 34000,
                'rooms' => 1,
                'floor' => 1,
                'total_floors' => 9,
                'area' => 33,
                'living_area' => 20,
                'kitchen_area' => 7,
                'main_image' => 'properties/flat10.jpg',
                'description' => 'Студия с современной планировкой.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],

            // ===== ПРОДАЖА: Дома и участки =====
            [
                'title' => 'Дом с участком в мкр. Аламедин',
                'type' => 'Дом',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Аламедин 10',
                'price' => 120000,
                'rooms' => 5,
                'floor' => 2,
                'total_floors' => 2,
                'area' => 200,
                'living_area' => 150,
                'kitchen_area' => 25,
                'main_image' => 'properties/house1.jpg',
                'description' => 'Просторный дом с садом и гаражом.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            [
                'title' => 'Уютный коттедж возле парка',
                'type' => 'Дом',
                'deal' => 'Продажа',
                'city' => 'Бишкек',
                'address' => 'ул. Киевская 78',
                'price' => 135000,
                'rooms' => 4,
                'floor' => 2,
                'total_floors' => 2,
                'area' => 180,
                'living_area' => 140,
                'kitchen_area' => 20,
                'main_image' => 'properties/house2.jpg',
                'description' => 'Современный коттедж с террасой.',
                'published' => true,
                'realtor_id' => $realtors->random()->id
            ],
            // ... Добавить остальные дома, коммерческая, аренда, новостройки, риелторы аналогично
        ];

        foreach ($properties as $prop) {
            Property::create($prop);
        }
    }
}
