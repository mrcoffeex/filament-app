<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id_number',
        'name',
        'gender',
        'year_level',
        'course'
    ];

    protected function casts(): array
    {
        return [
            'course' => 'array',
        ];
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
