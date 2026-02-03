<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

   protected $fillable = [
    'title',
    'type',
    'deal',
    'city',
    'address',
    'price',
    'rooms',
    'floor',
    'total_floors',
    'area',
    'living_area',
    'kitchen_area',
    'description',
    'realtor_id',
    'published',
    'main_image',
];


    // Связь с риелтором
    public function realtor()
    {
        return $this->belongsTo(Realtor::class);
    }

    // Связь с изображениями
    public function images()
    {
        return $this->hasMany(ListingImage::class);
    }

    // Главное изображение
    public function mainImage()
    {
        return $this->images()->where('is_main', true)->first();
    }

    // URL главного изображения
    public function getMainImageUrlAttribute()
    {
        return $this->mainImage() ? asset('storage/' . $this->mainImage()->path) : 'https://via.placeholder.com/300x200';
    }

}

