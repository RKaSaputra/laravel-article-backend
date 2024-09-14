<?php

namespace App\Http\Controllers\User;

use App\Models\Article;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use Illuminate\Http\Request;
use MongoDB\Laravel\Eloquent\Casts\ObjectId;


class ArticleController extends Controller
{
    use ResponseAPI;

    public function index()
    {
        return $this->success('Request data success.', ArticleResource::collection(Article::paginate(10)), 200);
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
                
                $comment['replies'][] = $reply;
                break;
            }
        }
        
        $article->comments = $article->comments;
        $article->save();
    }
}
