<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Получение всех черепах пользователя
    public function turtles()
    {
        return $this->hasMany(Turtle::class)->withTrashed();
    }

    public function friends(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friends_users', 'user_id', 'friend_id')
            ->withTimestamps();
    }

    public function addFriend(User $user): void
    {
        if ($this->is($user)) {
            throw ValidationException::withMessages(['friend' => 'Нельзя добавить себя в друзья.']);
        }

        $this->friends()->syncWithoutDetaching([$user->id]);
    }

    public function removeFriend(User $user): void
    {
        $this->friends()->detach($user->id);
    }

    public function friendsWith(User $user): bool
    {
        return $this->friends()->whereKey($user->id)->exists();
    }

    public function habitats(): HasMany
    {
        return $this->hasMany(Habitat::class);
    }
}
