<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_profile_rejects_another_users_name(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => $other->name,
            'email' => $user->email,
        ])->assertSessionHasErrors(['name' => 'Это имя уже занято. Выберите другое имя.']);

        $this->assertSame($user->name, $user->fresh()->name);
    }

    public function test_user_can_keep_their_name_and_open_their_catalog(): void
    {
        $user = User::factory()->create(['name' => 'Дарья Орлова']);

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => 'updated@example.test',
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Дарья Орлова',
            'email' => 'updated@example.test',
        ]);

        $url = route('users.turtles', ['user' => $user->name]);
        $this->assertSame('/users/Дарья Орлова/turtles', rawurldecode(parse_url($url, PHP_URL_PATH)));
        $this->get('/turtles')->assertOk()->assertSee('href="'.e($url).'"', false);
        $this->get($url)->assertOk()->assertViewHas('user', fn (User $owner) => $owner->is($user))
            ->assertSeeText('Мои черепахи');
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
