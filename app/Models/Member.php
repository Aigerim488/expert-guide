<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\MemberProperty;

class Member extends Authenticatable
{
    use Notifiable;

    protected $table = 'members'; // привязка к новой таблице

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function properties() {
    return $this->hasMany(MemberProperty::class, 'member_id');
}

}
