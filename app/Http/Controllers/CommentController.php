<?php
namespace App\Http\Controllers;
use App\Models\{Comment, Note, Post};
use Illuminate\Http\Request;

class CommentController
{
    /** Only the author may change the words, and only while they can still see the post. */
    public function update(Request $r, Comment $comment)
    {
        abort_unless((int) $comment->user_id === $r->user()->id, 403);
        Post::visibleTo($r->user())->findOrFail($comment->post_id);
        $comment->update($r->validate(['body' => 'required|string|max:1000']));
        return back()->withFragment('c'.$comment->id)->with('status', 'Comment updated.');
    }
    /** The author, or the owner of the post, may delete a comment. */
    public function destroy(Request $r, Comment $comment)
    {
        $me = $r->user()->id;
        $post = $comment->post;
        abort_unless((int) $comment->user_id === $me || (int) $post->user_id === $me, 403);
        Note::where('url', '/p/'.$post->id.'#c'.$comment->id)->delete();
        $comment->delete();
        return back()->withFragment('post-'.$post->id)->with('status', 'Comment deleted.');
    }
}
