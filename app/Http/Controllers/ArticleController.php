<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Http\Resources\CategoryResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('articles/index', [
            'articles' => ArticleResource::collection(
                Article::with(['category', 'user'])->latest()->get()
            ),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('articles/create', [
            'categories' => Inertia::defer(fn () => CategoryResource::collection(Category::all())),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id() ?? Article::first()?->user_id ?? User::first()?->id;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 's3');
            $validated['image'] = $path;
        }

        Article::create($validated);

        return redirect()->route('articles.index')
            ->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article): Response
    {
        return Inertia::render('articles/show', [
            'article' => new ArticleResource($article->load(['category', 'user'])),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article): Response
    {
        return Inertia::render('articles/edit', [
            'article' => new ArticleResource($article),
            'categories' => Inertia::defer(fn () => CategoryResource::collection(Category::all())),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('s3')->delete($article->image);
            }
            $path = $request->file('image')->store('articles', 's3');
            $validated['image'] = $path;
        }

        $article->update($validated);

        return redirect()->route('articles.index')
            ->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image) {
            Storage::disk('s3')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Article deleted successfully.');
    }

    /**
     * Proxy the image from MinIO.
     */
    public function image(Article $article): HttpResponse
    {
        if (! $article->image || ! Storage::disk('s3')->exists($article->image)) {
            abort(404);
        }

        return response(Storage::disk('s3')->get($article->image))
            ->header('Content-Type', (string) Storage::disk('s3')->mimeType($article->image));
    }
}
