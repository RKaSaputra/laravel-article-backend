<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Traits\ResponseAPI;
use Illuminate\Http\Request;
use MongoDB\Laravel\Eloquent\Casts\ObjectId;

class ArticleController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        $data = Article::all();

        return $this->success('Request data success.', $data, 200);
    }

    public function show($id)
    {
        $data = Article::findOrFail($id);

        return $this->success('Request Data Success', $data, 200);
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

        return $this->success('Article Created Successfully.', $data, 200);
    }
    
    public function addComment(Request $request, $articleId)
    {
        $article = Article::find($articleId);
        
        $newComment = [
            '_id' => new ObjectId(),
            'user_id' => new ObjectId($request->user_id),
            'content' => $request->content,
        ];
        
        $article->push('comments', $newComment);
        
        return $this->success('Comment added successfully.', $article, 200);
    }
    
    public function addReply(Request $request, $articleId, $commentId)
    {
        $article = Article::find($articleId);
        
        foreach($article->comments as $comment) {
            if((string) $comment['_id'] === $commentId){
                $reply = [
                    'user_id' => new ObjectId($request->user_id),
                    'content' => $request->content,
                ];
                
                $comment['balasan'][] = $reply;
                break;
            }
        }
        
        $article->comments = $article->comments;
        $article->save();
        
        return $this->success('Comment added successfully.', $article, 200);
    }

    


    public function update(Request $request, $id)
    {
        $data = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string|unique:articles',
            'status' => 'required',
            'tags' => 'required',
            'category_id' => 'required',
        ]);
        
        $data->update($validated);
        
        return $this->success('Article updated successfully', ['articles' => $data], 200);
    }

    public function destroy($id)
    {
        $data = Article::findOrFail($id);
        $data->delete();
        
        return $this->success('Article deleted successfully', null, 200);
    }
}
