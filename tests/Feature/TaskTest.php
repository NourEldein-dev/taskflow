<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_tasks_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('tasks.index'));

        $response->assertOk();
    }

    public function test_authenticated_user_can_create_a_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('tasks.store'), [
                'title' => 'Learn Docker',
                'description' => 'Practice Docker fundamentals',
                'status' => 'pending',
                'priority' => 'high',
                'due_date' => '2026-12-01',
            ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Learn Docker',
            'status' => 'pending',
            'priority' => 'high',
        ]);
    }

    public function test_authenticated_user_can_update_a_task(): void
    {
        $user = User::factory()->create();

        $task = $user->tasks()->create([
            'title' => 'Old Title',
            'description' => 'Old Description',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => '2026-12-10',
            ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);
    }

    public function test_authenticated_user_can_delete_a_task(): void
    {
        $user = User::factory()->create();

        $task = $user->tasks()->create([
            'title' => 'Task To Delete',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($user)
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_task_creation_requires_a_title(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('tasks.store'), [
                'title' => '',
                'description' => 'Test Description',
                'status' => 'pending',
                'priority' => 'medium',
            ]);

        $response->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }


    public function test_user_cannot_access_another_users_task(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $task = $owner->tasks()->create([
            'title' => 'Private Task',
            'description' => 'This task belongs to another user',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($anotherUser)
            ->get(route('tasks.show', $task));

        $response->assertNotFound();
    }


    public function test_user_cannot_update_another_users_task(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $task = $owner->tasks()->create([
            'title' => 'Original Title',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($anotherUser)
            ->put(route('tasks.update', $task), [
                'title' => 'Hacked Title',
                'status' => 'completed',
                'priority' => 'high',
            ]);

        $response->assertNotFound();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original Title',
        ]);
    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $task = $owner->tasks()->create([
            'title' => 'Protected Task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($anotherUser)
            ->delete(route('tasks.destroy', $task));

        $response->assertNotFound();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Protected Task',
        ]);
    }
}
