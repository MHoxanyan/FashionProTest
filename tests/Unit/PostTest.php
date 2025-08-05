<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class PostTest extends TestCase
{
    public string $url = 'api/posts';

    public function test_correct_store()
    {
        $user = User::factory(1)->create()->first();
        $content = 'Test post content';

        $data = [
            'user_id' => $user->id,
            'content' => $content,
        ];

        $resp = $this->postJson($this->url, $data);

        $resp->assertStatus(201);
        $this->assertDatabaseHas('posts', $data);
    }

    public function test_incorrect_store()
    {
        $resp = $this->postJson($this->url, [
            'user_id' => 'not-a-number',
            'content' => false,
        ]);

        $resp->assertStatus(422);
        $resp->assertJsonValidationErrors(['user_id', 'content']);
    }

    public function test_correct_update()
    {
        User::factory(1)->create();
        $post = Post::factory(1)->create()->first();
        $newContent = 'Updated content for post';

        $resp = $this->putJson($this->url . '/' . $post->id, [
            'content' => $newContent,
        ]);

        $resp->assertStatus(200);
        $resp->assertJson([
            'data' => [
                'id' => $post->id,
                'content' => $newContent,
                'user_id' => $post->user_id,
            ]
        ]);
    }

    public function test_incorrect_update()
    {
        User::factory(1)->create();
        $post = Post::factory(1)->create()->first();

        $resp = $this->putJson($this->url . '/' . $post->id, [
            'content' => 123,
        ]);

        $resp->assertStatus(422);
        $resp->assertJsonValidationErrors(['content']);
    }

    public function test_correct_destroy()
    {
        User::factory(1)->create();
        $post = Post::factory(1)->create()->first();

        $resp = $this->deleteJson($this->url . '/' . $post->id);

        $resp->assertStatus(204);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_correct_get_list()
    {
        User::factory(1)->create();
        Post::factory(1)->create();

        $resp = $this->getJson($this->url);

        $resp->assertStatus(200);
        $resp->assertJsonCount(1, 'data');
    }

    public function test_correct_show()
    {
        User::factory(1)->create();
        $post = Post::factory(1)->create()->first();

        $resp = $this->getJson($this->url . '/' . $post->id);

        $resp->assertStatus(200);
        $resp->assertJsonPath('data.id', $post->id);
    }

    public function test_correct_get_list_by_user_id()
    {
        $user = User::factory(1)->create()->first();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $resp = $this->getJson($this->url . '/byUser/' . $user->id);

        $resp->assertStatus(200);
        $resp->assertJsonPath('data.0.id', $post->id);
        $resp->assertJsonPath('data.0.user_id', $user->id);
    }
}
