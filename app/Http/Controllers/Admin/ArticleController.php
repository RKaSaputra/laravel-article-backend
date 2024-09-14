<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    use ResponseAPI;

    public function show($id)
    {
        return $this->success('Request Data Success', new ArticleResource(Article::findOrFail($id)), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string|unique:articles',
            'author_id' => 'required',
            'status' => 'required',
            'tags' => 'required',
            'category_id' => 'required',
        ]);

        $data = Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'author_id' => $request->author_id,
            'status' => $request->status,
            'tags' => $request->tags,
            'category_id' => $request->category_id,
        ]);

        return $this->success('Article Created Successfully.', new ArticleResource($data), 200);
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
        
        $data = Article::findOrFail($id);
        $data->update($validated);
        
        return $this->success('Article updated successfully', new ArticleResource($data), 200);
    }

    public function destroy($id)
    {
        $data = Article::findOrFail($id);
        $data->delete();
        
        return $this->success('Article deleted successfully', null, 200);
    }
}
