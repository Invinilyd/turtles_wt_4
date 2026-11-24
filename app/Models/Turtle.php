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
            'user_id' => 'integer',
        ];
    }
    // Получение владельца черепахи
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Мутатор для даты
    public function setDiscoveryDateAttribute($value): void
    {
        $this->attributes['discovery_date'] = $value
            ? date('Y-m-d', strtotime($value))
            : null;
    }
}
