<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Turtle;
use Tests\TestCase;

class FeedTest extends TestCase
{
    use RefreshDatabase;

    private function turtle(User $owner, string $name, string $date): Turtle
    {
        $this->actingAs($owner);
        $turtle = new Turtle([
            'name' => $name, 'latin_name' => 'Testudines', 'category' => 'Тест',
            'description' => 'Описание', 'short_description' => 'Описание', 'image' => '',
        ]);
        $turtle->created_at = $date;
        $turtle->save();

        return $turtle;
    }

    public function test_personal_feed_and_named_navigation(): void
    {
        $viewer = User::factory()->create(['name' => 'Анна Орлова']);
        $other = User::factory()->create();
        $url = route('users.feed', $viewer->name);
        $this->get($url)->assertRedirect(route('login'));
        $this->get('/turtles')->assertDontSeeText('Моя лента');
        $this->actingAs($viewer)->get('/turtles')->assertSee('href="'.e($url).'"', false);
        $this->assertSame('/users/Анна Орлова/feed', rawurldecode(parse_url($url, PHP_URL_PATH)));
        $this->get($url)->assertOk()->assertSeeText('В вашей ленте пока нет черепах.');
        $this->get(route('users.feed', $other->name))->assertForbidden();
    }

    public function test_membership_order_restore_and_card_actions(): void
    {
        [$viewer, $friend, $stranger] = User::factory()->count(3)->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $this->turtle($viewer, 'Собственная', '2026-03-01');
        $this->turtle($stranger, 'Посторонняя', '2026-03-01');
        $first = $this->turtle($friend, 'Первая', '2026-02-01');
        $second = $this->turtle($friend, 'Вторая', '2026-02-01');
        $old = $this->turtle($friend, 'Старая', '2026-01-01');
        $old->delete();
        $stranger->addFriend($viewer);
        $url = route('users.feed', $viewer->name);
        $this->actingAs($viewer)->get($url)->assertViewHas('turtles', fn ($rows) => $rows->isEmpty());
        $viewer->addFriend($friend);
        $this->get($url)->assertOk()
            ->assertViewHas('turtles', fn ($rows) => $rows->modelKeys() === [$second->id, $first->id])
            ->assertSee(route('habitats.index', $first))->assertSee(route('turtles.show', $first))
            ->assertDontSeeText('Редактировать')->assertDontSeeText('Удалить');
        $this->get(route('habitats.index', $first))->assertOk();
        $this->get(route('turtles.show', $first), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->actingAs($admin);
        $old->restore();
        $admin->addFriend($friend);
        $this->get(route('users.feed', $admin->name))->assertSeeText('Редактировать')->assertSeeText('Удалить');
        $this->actingAs($viewer)->get($url)
            ->assertViewHas('turtles', fn ($rows) => $rows->modelKeys() === [$second->id, $first->id, $old->id]);
        $viewer->removeFriend($friend);
        $this->get($url)->assertViewHas('turtles', fn ($rows) => $rows->isEmpty());
    }
}

