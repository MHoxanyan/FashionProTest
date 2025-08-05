<?php

namespace App\Services;

use App\Models\Comment;

class CommentService extends CRUDService
{
    public function __construct()
    {
        $this->model = new Comment();
    }

    /**
     * @param int $user_id
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function findByUser(int $user_id): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Comment::query()
            ->where('user_id', $user_id)
            ->paginate(10);
    }

    /**
     * @param int $post_id
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function findByPost(int $post_id): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Comment::query()->whereHas('post', function ($query) use ($post_id) {
            $query->where('id', $post_id);
        })->paginate(10);
    }

}
