<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realtor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'agency',  // Это поле есть в вашей таблице
        'email',
        'avatar',
        'about',
    ];

    // Аксессор для определения типа
    public function getTypeAttribute()
    {
        // Если есть название агентства - это агентство
        if (!empty($this->agency) && trim($this->agency) !== '') {
            // Проверяем, если в названии есть слова, указывающие на застройщика
            $agencyLower = strtolower($this->agency);
            $developerKeywords = ['строй', 'build', 'development', 'инвест', 'застрой'];
            
            foreach ($developerKeywords as $keyword) {
                if (str_contains($agencyLower, $keyword)) {
                    return 'developer';
                }
            }
            
            return 'agency';
        }
        
        // Если нет агентства - это индивидуальный риэлтор
        return 'agent';
    }
}