<?php

namespace Database\Seeders;

use App\Models\Realtor;
use Illuminate\Database\Seeder;

class RealtorSeeder extends Seeder
{
    public function run()
    {
        // Агентства
        Realtor::create([
            'name' => 'Элит Недвижимость',
            'slug' => 'elit-realty',
            'type' => 'agency',
            'phone' => '+996 (550) 123-456',
            'email' => 'info@elit.kg',
            'website' => 'https://elit.kg',
            'address' => 'г. Бишкек, ул. Московская, 123',
            'description' => 'Ведущее агентство недвижимости в Бишкеке',
            'experience_years' => 15,
            'is_featured' => true,
        ]);
        
        // Застройщики
        Realtor::create([
            'name' => 'СтройГрад',
            'slug' => 'stroygrad',
            'type' => 'developer',
            'phone' => '+996 (777) 888-999',
            'email' => 'sales@stroygrad.kg',
            'address' => 'г. Бишкек, пр. Чуй, 45',
            'description' => 'Строительство жилых комплексов премиум-класса',
            'properties_sold' => 250,
            'is_featured' => true,
        ]);
        
        // Риэлторы
        Realtor::create([
            'name' => 'Айгуль Сатымова',
            'slug' => 'aigul-satymova',
            'type' => 'agent',
            'phone' => '+996 (705) 123-456',
            'email' => 'aigul@email.com',
            'description' => 'Сертифицированный риэлтор, специалист по элитной недвижимости',
            'experience_years' => 8,
            'properties_sold' => 120,
            'is_featured' => true,
        ]);
    }
}