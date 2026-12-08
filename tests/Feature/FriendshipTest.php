<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FriendshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_direction_and_idempotent_changes(): void
    {
        [$a, $b] = User::factory()->count(2)->create();
        $a->addFriend($b);
        $a->addFriend($b);
        $this->assertTrue($a->friends()->sole()->is($b));
        $this->assertTrue($a->friendsWith($b));
        $this->assertFalse($b->friendsWith($a));
        $this->assertNotNull($a->friends()->sole()->pivot->created_at);
        $a->removeFriend($b);
        $a->removeFriend($b);
        $this->assertFalse($a->friendsWith($b));
    }

    public function test_self_friendship_is_rejected_by_model(): void
    {
        $user = User::factory()->create();
        $this->expectException(ValidationException::class);
        $user->addFriend($user);
    }

    public function test_database_constraints_and_cascades(): void
    {
        [$a, $b, $c] = User::factory()->count(3)->create();
        $a->addFriend($b);
        $b->addFriend($c);
        $a->addFriend($c);
        foreach ([[$a->id, $a->id], [$a->id, 99999], [99999, $a->id], [$a->id, $b->id]] as [$from, $to]) {
            try {
                DB::table('friends_users')->insert(['user_id' => $from, 'friend_id' => $to]);
                $this->fail('Ожидался отказ SQLite.');
            } catch (QueryException $e) {
                $this->assertEquals('23000', $e->getCode());
            }
        }
        $b->delete();
        $this->assertDatabaseCount('friends_users', 1);
        $this->assertTrue($a->friendsWith($c));
    }

    public function test_routes_and_buttons_for_guests_members_and_admins(): void
    {
        $target = User::factory()->create();
        $add = route('users.befriend', $target->name);
        $remove = route('users.unfriend', $target->name);
        $this->post($add)->assertRedirect(route('login'));
        $this->post($remove)->assertRedirect(route('login'));

        foreach ([false, true] as $admin) {
            $actor = User::factory()->create(['is_admin' => $admin]);
            $self = route('users.befriend', $actor->name);
            $this->actingAs($actor)->get('/users')->assertSee($add)->assertDontSee($remove)->assertDontSee($self);
            $this->post($self)->assertUnprocessable();
            $this->post($add, ['user_id' => $target->id])->assertRedirect(route('users.index'));
            $this->assertTrue($actor->friendsWith($target));
            $this->get('/users')->assertSee($remove)->assertDontSee($add)->assertSeeText('В друзьях');
            $this->post($remove)->assertRedirect(route('users.index'));
            $this->assertDatabaseEmpty('friends_users');
        }
    }

    public function test_migration_down_removes_only_friendship_table(): void
    {
        $user = User::factory()->create();
        $migration = require database_path('migrations/2026_12_09_000000_create_friends_users_table.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('friends_users'));
        $this->assertTrue(User::findOrFail($user->id)->is($user));
        $this->assertTrue(Schema::hasTable('habitats'));
    }
}

