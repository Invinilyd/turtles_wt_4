<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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

    // Проверка аутентификации и прав доступа к объектам
    protected static function booted()
    {

        static::creating(function ($turtle) {
            if (!Auth::check()) {
                abort(401);
            }

            $turtle->user_id = Auth::id();
        });

        static::updating(function ($turtle){
            if (!Auth::check()) {
                abort(401);
            }

            if (Auth::id() !== $turtle->user_id && !Auth::user()->is_admin) {
                abort(403);
            }
        });

        static::deleting(function ($turtle) {
            if (!Auth::check()) {
                abort(401);
            }

            if (Auth::id() !== $turtle->user_id && !Auth::user()->is_admin) {
                abort(403);
            }
        });

        // Восстановление и окончательное удаление доступны только администратору
        static::restoring(function () {
            Gate::authorize('admin-only');
        });

        static::forceDeleting(function () {
            Gate::authorize('admin-only');
        });
    }

    public function habitats(): HasMany
    {
        return $this->hasMany(Habitat::class);
    }
}
