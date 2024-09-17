<?php

namespace App\Http\Controllers\User;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Uuid;

class ArticleController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        $article = Article::paginate(10);

        return $this->success('Request data success.', ArticleResource::collection($article), 200);
        
    }
    
    public function getByCategory($categoryId)
    {
        $article = Article::where('category_id', $categoryId)->get();
        
        return $this->success('Articles filtered by category.', ArticleResource::collection($article), 200);
    }
    
    public function getArticlesByTag($tagId)
    {
        $article = Article::where('tags', 'like', '%' . $tagId . '%')->get();
        
        return $this->success('Articles filtered by Tag.', ArticleResource::collection($article), 200);
    }

    public function comment(Request $request, $articleId) 
    {
        $article = Article::find($articleId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }

        $comment = [
            '_id' => (string) Uuid::uuid4(),
            'user_id' => Auth::user()->id,
            'content' => $request->content,
            'created_at' => date('Y-m-d H:i:s'),
            'replies' => [] 
        ];

        $article->push('comments', $comment);
    }

    public function reply(Request $request, $articleId, $commentId)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $reply = [
            '_id' => (string) Uuid::uuid4(), // Generate a new UUID for reply
            'user_id' => Auth::user()->id,
            'content' => $request->input('content'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $article = Article::where('_id', $articleId)
                        ->where('comments._id', $commentId)
                        ->update([
                            '$push' => ['comments.$.replies' => $reply]
                        ]);

        if (!$article) {
            return response()->json(['message' => 'Article or comment not found'], 404);
        }

        return response()->json(['message' => 'Reply added successfully']);
    }


    public function like(Request $request, $articleId)
    {

        $article = Article::findOrFail($articleId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }
        $user = $request->user();
        

        $like = Like::where('user_id', $user->id)
                        ->where('article_id', $articleId)
                        ->first();
        
        if($like) {
            $like->delete();
        } else {
            $like = new Like();
            $like->user_id = $user->id;
            $like->article_id = $articleId;
        }

        $like->save();
    }



    // public function like($id, Request $request)
    // {
    //     $article = Article::findOrFail($id);

    //     $user = Auth::user()->id;

    //     $article->increment('likes');

    //     $user->likes()->create([
    //         'article_id' => $article->_id,
    //     ]);
    // }
}
