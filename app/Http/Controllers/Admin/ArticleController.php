<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    use ResponseAPI;

    public function show($id)
    {
        return $this->success('Request data success', new ArticleResource(Article::with('comments.replies')->findOrFail($id)), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:articles',
            'content' => 'required|string',
            'status' => 'required|in:draft,waiting_for_approval,published',
            'tags' => 'required',
            'category_id' => 'required',
        ]);
        
        $user = Auth::user();
        $role = $user->role;
        
        $validated['author_id'] = $user->id;
        
        if ($role === 'admin-journalist' && $validated['status'] === 'published') {
            return $this->error('You are not admin-editor.', 403);
        }
        
        $article = Article::create($validated);

        return $this->success('Article created successfully.', new ArticleResource($article), 200);
    }

    public function approve($articleId)
    {
        $article = Article::find($articleId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }
        
        $user = Auth::user();
        $role = $user->role;
        
        if ($role !== 'admin-editor') {
            return $this->error('Only admin-editor can approve articles.', 403);
        }
        
        if ($article->status !== 'waiting_for_approval') {
            return $this->error('Article is not in a state that can be approved.', 400);
        }

        $article->status = 'published';
        $article->save();

        return $this->success('Article approved and published successfully.', new ArticleResource($article), 200);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string|unique:articles',
            'status' => 'required',
            'tags' => 'required',
            'category_id' => 'required',
        ]);
        
        $article = Article::findOrFail($id);
        $article->update($validated);
        
        return $this->success('Article updated successfully', new ArticleResource($article), 200);
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        
        return $this->success('Article deleted successfully', null, 200);
    }
}
