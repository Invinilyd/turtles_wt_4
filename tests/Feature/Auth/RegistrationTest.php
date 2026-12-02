<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_rejects_an_existing_name(): void
    {
        $owner = User::factory()->create(['name' => 'Дарья Орлова']);

        $this->post('/register', [
            'name' => $owner->name,
            'email' => 'new-user@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['name' => 'Это имя уже занято. Выберите другое имя.']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('turtles.index'));
    }
}
