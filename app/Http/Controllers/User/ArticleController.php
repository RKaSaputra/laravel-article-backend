<?php

namespace App\Http\Controllers\User;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Comment;
use App\Models\Reply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        $article = Article::paginate(10);

        return $this->success('Request data success.', ArticleResource::collection($article), 200);
        
    }

    public function comment(Request $request, $articleId) 
    {
        $article = Article::find($articleId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }

        $request['user_id'] = Auth::user()->id;
        $request['article_id'] = $articleId;

        $validated = $request->validate([
            'content' => 'required', 
        ]);

        $comment = Comment::create($request->all());
    }

    public function reply(Request $request, $articleId, $commentId)
    {
        $article = Article::find($articleId);
        $comment = Comment::find($commentId);

        if (!$article) {
            return $this->error('Article not found.', 404);
        }

        if (!$comment) {
            return $this->error('Comment not found.', 404);
        }

        $request['user_id'] = Auth::user()->id;
        $request['comment_id'] = $commentId;

        $validated = $request->validate([
            'content' => 'required',
        ]);

        $reply = Reply::create($request->all()); 
    }
}
