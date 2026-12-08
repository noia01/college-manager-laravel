<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'course',
        'specialty',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(\App\Models\College\Student::class);
    }
}
