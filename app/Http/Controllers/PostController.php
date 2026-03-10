<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $query =  Post::with('category', 'user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }
        $posts = $query->orderBy('id', 'desc')->paginate(6);

        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        //
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');

            // Generate a unique filename
            $filename = time() . '.' . $image->getClientOriginalExtension();

            // Move the file to public/covers folder
            $image->move(public_path('covers'), $filename);

            // Save the URL path for frontend
            $data['featured_image'] = url('covers/' . $filename);
        } else {
            // If no file uploaded, set to null so DB default is used
            unset($data['featured_image']);
        }
        $post = Post::create($data);
        $post->load('user', 'category');
        return new PostResource($post);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $post = Post::findOrFail($id);
        $post->load('user', 'category');
        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePostRequest $request, string $id)
    {
        //
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');

            // Generate a unique filename
            $filename = time() . '.' . $image->getClientOriginalExtension();

            // Move the file to public/covers folder
            $image->move(public_path('covers'), $filename);

            // Save the URL path for frontend
            $data['featured_image'] = url('covers/' . $filename);
        } else {
            // If no file uploaded, set to null so DB default is used
            unset($data['featured_image']);
        }
        $post = Post::findOrFail($id);
        $post->update($data);
        $post->load('user', 'category');
        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->noContent();
    }
}
