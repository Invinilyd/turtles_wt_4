<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Turtle extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'latin_name',
        'category',
        'short_description',
        'description',
        'image',
        'discovery_date',
    ];

    protected function casts(): array
    {
        return [
            'discovery_date' => 'date',
        ];
    }

    // Мутатор для даты
    public function setDiscoveryDateAttribute($value): void
    {
        $this->attributes['discovery_date'] = $value
            ? date('Y-m-d', strtotime($value))
            : null;
    }
}
