<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\CommentLike;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    /**
     * Store a new comment.
     */
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['article_id'] = $article->id;
        $validated['is_approved'] = true; // Auto-approve comments

        $comment = Comment::create($validated);

        // Load relationships for the response
        $comment->load(['user', 'replies' => function($query) {
            $query->with('user');
        }]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'comment' => $comment,
                'html' => view('articles.partials.comment-single', compact('comment', 'article'))->render(),
                'message' => 'Comment added successfully.'
            ]);
        }

        return back()->with('success', 'Comment added successfully.');
    }

    /**
     * Approve a comment (for moderation).
     */
    public function approve(Comment $comment): RedirectResponse
    {
        // Check if user can approve (article author)
        if ($comment->article->user_id !== auth()->id()) {
            abort(403);
        }

        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Comment approved.');
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        // Check if user can delete (comment author or article author)
        if ($comment->user_id !== auth()->id() && $comment->article->user_id !== auth()->id()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }

    /**
     * Toggle like/dislike on a comment.
     */
    public function toggleLike(Comment $comment, Request $request): JsonResponse
    {
        $type = $request->get('type'); // 'like' or 'dislike'

        if (!in_array($type, ['like', 'dislike'])) {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        $existingLike = CommentLike::where('user_id', auth()->id())
            ->where('comment_id', $comment->id)
            ->first();

        if ($existingLike) {
            if ($existingLike->type === $type) {
                // User is removing their like/dislike
                $existingLike->delete();
            } else {
                // User is changing from like to dislike or vice versa
                $existingLike->update(['type' => $type]);
            }
        } else {
            // User is adding a new like/dislike
            CommentLike::create([
                'user_id' => auth()->id(),
                'comment_id' => $comment->id,
                'type' => $type,
            ]);
        }

        return response()->json([
            'likes_count' => $comment->fresh()->likes_count,
            'dislikes_count' => $comment->fresh()->dislikes_count,
            'user_interaction' => $comment->fresh()->user_interaction,
        ]);
    }
}
