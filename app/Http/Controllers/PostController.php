<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\PostStoreFormRequest;
use App\Http\Requests\Post\PostUpdateFormRequest;
use App\Http\Resources\PostResource;
use App\Services\PostService;

class PostController extends Controller
{
    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = $this->service->getList();
        $collection = PostResource::collection($posts);

        return $this->jsonResponse($collection, additional: [
            'per_page' => $posts->perPage(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'total' => $posts->total(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostStoreFormRequest $request)
    {
        $post = $this->service->create($request->validated());

        return $this->jsonResponse(PostResource::make($post), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = $this->service->find($id);

        return $this->jsonResponse(PostResource::make($post));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostUpdateFormRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return $this->jsonResponse(PostResource::make($this->service->find($id)));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->service->delete($id);

        return $this->jsonResponse(status: 204);
    }

    public function getByUser(int $user_id)
    {
        $posts = $this->service->getByUserId($user_id);
        $collection = PostResource::collection($posts);

        return $this->jsonResponse($collection, additional: [
            'per_page' => $posts->perPage(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
            'total' => $posts->total(),
        ]);
    }
}
