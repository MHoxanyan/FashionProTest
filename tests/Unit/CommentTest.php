<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class CommentTest extends TestCase
{
    public string $url = 'api/comments';

    public function test_correct_store()
    {
        $user = User::factory(1)->create()->first();
        $post = Post::factory(1)->create()->first();
        $content = 'Test Testikovich';

        $data = [
            'user_id' => $user->id,
            'post_id' => $post->id,
            'content' => $content,
        ];

        $resp = $this->postJson($this->url, $data);

        $resp->assertStatus(201);
        $this->assertDatabaseHas('comments', $data);
    }

    public function test_incorrect_store()
    {
        $resp = $this->postJson($this->url, [
            'user_id' => 'n',
            'post_id' => 1000,
            'content' => false,
        ]);

        $resp->assertStatus(422);
        $resp->assertJsonValidationErrors(['content', 'user_id', 'post_id']);
    }

    public function test_correct_update() {
        User::factory(1)->create();
        Post::factory(1)->create();
        $content = 'Not possible';
        $comment = Comment::factory(1)->create()->first();
        $resp = $this->putJson($this->url . '/' . $comment->id, [
            'content'  => $content,
        ]);

        $resp->assertStatus(200);
        $resp->assertJson([
            'data' => [
                'id' => $comment->id,
                'content' => $content,
                'post_id' => $comment->post_id,
            ]
        ]);
    }

    public function test_incorrect_update()
    {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->putJson($this->url . '/' . $comment->id, [
            'content'  => 123,
            'post_id'  => 12,
        ]);

        $resp->assertStatus(422);
        $resp->assertJsonValidationErrors(['content', 'post_id']);
    }

    public function test_correct_destroy() {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->deleteJson($this->url . '/' . $comment->id);
        $resp->assertStatus(204);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_correct_get_list()
    {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->getJson($this->url);

        $resp->assertStatus(200);
        $resp->assertJsonCount(1,'data');
    }

    public function test_correct_show()
    {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->getJson($this->url . '/' . $comment->id);

        $resp->assertStatus(200);
        $resp->assertJsonPath('data.id', $comment->id);
    }

    public function test_correct_get_list_by_user_id()
    {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->getJson($this->url . '/byUser/' . $comment->user_id);
        $resp->assertStatus(200);
        $resp->assertJsonPath('data.0.id', $comment->id);
        $resp->assertJsonPath('data.0.user_id', $comment->user_id);
    }

    public function test_correct_get_list_by_post()
    {
        User::factory(1)->create();
        Post::factory(1)->create();
        $comment = Comment::factory(1)->create()->first();

        $resp = $this->getJson($this->url . '/byPost/' . $comment->post_id);

        $resp->assertStatus(200);
        $resp->assertJsonPath('data.0.id', $comment->id);
        $resp->assertJsonPath('data.0.post_id', $comment->post_id);
    }
}
