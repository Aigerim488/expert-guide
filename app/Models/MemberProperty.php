<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberProperty extends Model
{
    protected $table = 'member_properties';

    protected $fillable = [
        'member_id',
        'title',
        'description',
        'active',
    ];

    public function member() {
        return $this->belongsTo(Member::class);
    }
}
