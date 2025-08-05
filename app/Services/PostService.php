<?php

namespace App\Services;

use App\Models\Post;

class PostService extends CRUDService
{
    public function __construct()
    {
        $this->model = new Post();
    }

    /**
     * @param int $user_id
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getByUserId(int $user_id): \Illuminate\Pagination\LengthAwarePaginator
    {
        return Post::query()
            ->where('user_id', $user_id)
            ->paginate(15);
    }
}
