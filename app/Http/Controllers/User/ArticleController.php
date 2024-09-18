<?php

namespace App\Http\Controllers\User;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use MongoDB\BSON\ObjectId;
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
            '_id' => (string) new ObjectId(),
            'user_id' => Auth::user()->id,
            'content' => $request->content,
            'created_at' => date('Y-m-d H:i:s'),
            'replies' => [] 
        ];

        $article->push('comments', $comment);
        return $this->success('Comment added successfully.', null , 200);
    }

    public function reply(Request $request, $articleId, $commentId)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $reply = [
            '_id' => (string) Uuid::uuid4(),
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
            return $this->error('Article or comment not found.', 404);
        }

        return $this->success('Reply added successfully.', null , 200);
    }

    public function like($articleId)
    {
        $article = Article::find($articleId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }

        if (is_null($article->likes)) {
            $article->likes = 0;
        }

        $article->increment('likes');

        return $this->success('like added successfully.', null, 200);
    }
}
