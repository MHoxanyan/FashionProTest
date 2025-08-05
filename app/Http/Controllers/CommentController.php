<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comment\CommentStoreFormRequest;
use App\Http\Requests\Comment\CommentUpdateFormRequest;
use App\Http\Resources\CommentResource;
use App\Services\CommentService;

class CommentController extends Controller
{
    public function __construct(CommentService $commentService)
    {
        $this->service = $commentService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = $this->service->getList();
        $collection = CommentResource::collection($comments);

        return $this->jsonResponse($collection, additional: [
            'per_page' => $comments->perPage(),
            'current_page' => $comments->currentPage(),
            'last_page' => $comments->lastPage(),
            'total' => $comments->total(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentStoreFormRequest $request)
    {
        $comment = $this->service->create($request->validated());

        return $this->jsonResponse(CommentResource::make($comment), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $comment = $this->service->find($id);

        return $this->jsonResponse(new CommentResource($comment));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentUpdateFormRequest $request, string $id)
    {
        $this->service->update($id, $request->validated());

        return $this->jsonResponse(CommentResource::make($this->service->find($id)));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->service->delete($id);

        return $this->jsonResponse(status: 204);
    }

    public function getByPost(int $post_id)
    {
        $comments = $this->service->findByPost($post_id);
        $collection = CommentResource::collection($comments);

        return $this->jsonResponse($collection, additional: [
            'per_page' => $comments->perPage(),
            'current_page' => $comments->currentPage(),
            'last_page' => $comments->lastPage(),
            'total' => $comments->total(),
        ]);
    }

    public function getByUser(int $user_id)
    {
        $comments = $this->service->findByUser($user_id);
        $collection = CommentResource::collection($comments);

        return $this->jsonResponse($collection, additional: [
            'per_page' => $comments->perPage(),
            'current_page' => $comments->currentPage(),
            'last_page' => $comments->lastPage(),
            'total' => $comments->total(),
        ]);
    }
}
