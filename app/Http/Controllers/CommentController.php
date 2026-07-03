<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\StoreCommentRequest;
use App\Models\{Comment, Task};
 
class CommentController extends Controller {
    public function store(StoreCommentRequest $request, Task $task) {
        $task->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated()['body'],
        ]);
        return back()->with('success', 'Comentario publicado.');
    }
 
    public function destroy(Comment $comment) {
        $this->authorize('delete', $comment);
        $comment->delete();
        return back()->with('success', 'Comentario eliminado.');
    }
}
 
