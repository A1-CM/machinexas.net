<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EducationAdministrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_learning_material_requires_sign_in_and_only_published_lessons_are_visible(): void
    {
        $published = Lesson::factory()->create(['slug' => 'budget-basics', 'title' => 'Budget basics']);
        $draft = Lesson::factory()->create(['slug' => 'private-draft', 'is_published' => false]);

        $this->get(route('learning.index'))->assertRedirectToRoute('login');
        $this->actingAs(User::factory()->create())
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
        $this->get(route('learning.show', $draft->slug))->assertNotFound();
    }

    public function test_only_content_administrators_can_manage_lessons(): void
    {
        $member = User::factory()->create();
        $this->actingAs($member)->get(route('admin.lessons.index'))->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.lessons.index'))->assertOk();
    }

    public function test_administrator_can_grant_role_but_cannot_remove_own_access(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $member = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.users.role.update', $member), ['is_admin' => '1'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $member->id, 'is_admin' => true]);
        $this->assertDatabaseHas('user_activities', ['user_id' => $admin->id, 'event' => 'admin.user_role_changed']);

        $this->put(route('admin.users.role.update', $admin), ['is_admin' => '0'])
            ->assertSessionHasErrors('is_admin');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_admin' => true]);
    }

    public function test_content_administrator_can_publish_a_lesson(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.lessons.store'), [
            'slug' => 'planning-ahead',
            'title' => 'Planning ahead',
            'topic' => 'Planning',
            'summary' => 'A short, general planning lesson.',
            'content' => 'Think about upcoming expenses and review your estimates.',
            'read_minutes' => 2,
            'is_published' => '1',
        ])->assertRedirectToRoute('admin.lessons.index');

        $this->assertDatabaseHas('lessons', [
            'slug' => 'planning-ahead',
            'created_by' => $admin->id,
            'is_published' => true,
        ]);
    }
}
