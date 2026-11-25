<?php

namespace Modules\Comment\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Comment\Models\Comment;
use Modules\Product\Models\Product;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'commentable_type' => 'required|string',
            'commentable_id' => 'required|integer',
            'comment' => 'required|string',
            'parent_id' => 'nullable|integer',
        ]);

        $type = $validated['commentable_type'];

        // Resolve legacy morph-map aliases.
        $modelClass = Relation::getMorphedModel($type)
            ?? (class_exists($type) ? $type : null);

        // Only allow models supported by this endpoint.
        if ($modelClass !== Product::class) {
            return response()->json([
                'error' => 'Invalid commentable type'
            ], 422);
        }

        $commentable = $modelClass::find($validated['commentable_id']);

        if (!$commentable) {
            return response()->json([
                'error' => 'Commentable not found'
            ], 404);
        }

        $comment = $commentable->comments()->create([
            'user_id' => $validated['user_id'],
            'comment' => $validated['comment'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        if ($commentable instanceof Product) {
            Cache::forget("product_single_page_{$commentable->slug}");
        }

        return response()->json([
            'success' => true,
            'comment' => $comment->load('user', 'child'),
        ]);
    }
}
