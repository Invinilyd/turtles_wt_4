<?php

namespace Tests\Feature;

use App\Models\Habitat;
use App\Models\Turtle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitatTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Turtle $turtle;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->actingAs($this->owner);
        $this->turtle = $this->createTurtle();
        auth()->forgetGuards();
    }

    private function createTurtle(): Turtle
    {
        return Turtle::create([
            'name' => 'Болотная черепаха',
            'latin_name' => 'Emys orbicularis',
            'category' => 'Пресноводные',
            'short_description' => 'Тестовая запись',
            'description' => 'Тестовая запись',
            'image' => 'fixture.jpg',
        ]);
    }

    private function fields(): array
    {
        return ['name' => 'Тихая заводь', 'description' => 'Мелководье с камышами.'];
    }

    public function test_guest_can_read_habitats_but_cannot_open_or_submit_form(): void
    {
        $url = route('habitats.index', $this->turtle);

        $this->get($url)->assertOk()->assertSeeText('пока нет мест обитания')
            ->assertDontSeeText('Добавить место обитания');
        $this->get(route('habitats.create', $this->turtle))->assertRedirect(route('login'));
        $this->post($url, $this->fields())->assertRedirect(route('login'));
        $this->assertDatabaseCount('habitats', 0);
    }

    public function test_owner_can_add_a_habitat_and_see_confirmation(): void
    {
        $url = route('habitats.index', $this->turtle);
        $this->actingAs($this->owner)->post($url, $this->fields())
            ->assertRedirect($url)->assertSessionHas('success', 'Место обитания добавлено.');
        $this->get($url)->assertOk()->assertSeeText('Место обитания добавлено.')
            ->assertSeeText('Тихая заводь')->assertSeeText('Мелководье с камышами.')
            ->assertSeeText($this->owner->name)->assertSeeText(now()->format('d.m.Y'));
    }

    public function test_another_author_can_add_a_habitat_but_cannot_override_its_keys(): void
    {
        $author = User::factory()->create();
        $this->actingAs($author);
        $other = $this->createTurtle();
        $url = route('habitats.index', $this->turtle);

        $this->post($url, $this->fields() + ['user_id' => $this->owner->id, 'turtle_id' => $other->id])
            ->assertRedirect($url);
        $habitat = Habitat::sole();
        $this->assertTrue($habitat->user->is($author));
        $this->assertTrue($habitat->turtle->is($this->turtle));
        $this->get(route('habitats.index', $other))->assertOk()->assertDontSeeText($habitat->name);
        $this->get($url)->assertViewHas('habitats', fn ($list) => $list->sole()->relationLoaded('user'));
    }

    public function test_required_fields_types_and_name_length_are_validated(): void
    {
        $this->actingAs($this->owner);
        $url = route('habitats.store', $this->turtle);
        $this->post($url, [])->assertSessionHasErrors([
            'name' => 'Введите название места обитания.',
            'description' => 'Введите описание места обитания.',
        ]);
        $this->post($url, ['name' => ['x'], 'description' => ['x']])->assertSessionHasErrors(['name', 'description']);
        $this->post($url, ['name' => str_repeat('x', 256), 'description' => 'описание'])
            ->assertSessionHasErrors('name');
        $this->assertDatabaseCount('habitats', 0);
        $this->post($url, ['name' => str_repeat('x', 255), 'description' => 'описание'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('habitats', 1);
    }

    public function test_missing_and_deleted_turtles_return_404_and_restore_reopens_the_list(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('habitats.store', $this->turtle), $this->fields());
        $this->turtle->delete();

        foreach ([$this->turtle->id, $this->turtle->id + 1] as $id) {
            $this->get(route('habitats.index', $id))->assertNotFound();
            $this->get(route('habitats.create', $id))->assertNotFound();
            $this->post(route('habitats.store', $id), $this->fields())->assertNotFound();
        }

        $this->get(route('turtles.index'))->assertSeeText('Удалена')
            ->assertDontSee(route('habitats.index', $this->turtle));
        $this->post(route('turtles.restore', $this->turtle->id))->assertRedirect();
        $this->get(route('habitats.index', $this->turtle))->assertOk()->assertSeeText('Тихая заводь');
        $this->assertDatabaseCount('habitats', 1);
    }

    public function test_catalog_links_and_form_controls_match_each_role(): void
    {
        $index = route('habitats.index', $this->turtle);
        $create = route('habitats.create', $this->turtle);
        $this->get(route('turtles.index'))->assertSee($index)->assertSeeText('Места обитания');

        foreach ([$this->owner, User::factory()->create(), User::factory()->create(['is_admin' => true])] as $user) {
            $this->actingAs($user)->get(route('turtles.index'))->assertOk()->assertSee($index);
            $this->get($index)->assertSee($create)->assertSeeText('Добавить место обитания');
            $this->get($create)->assertOk()->assertSee('name="_token"', false)->assertSeeText('Отмена')
                ->assertDontSee('name="user_id"', false)->assertDontSee('name="turtle_id"', false);
        }
    }
}

