<?php

namespace Modules\Comment\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Comment\Models\Comment;
use Modules\Product\Models\Product;
use RealRashid\SweetAlert\Facades\Alert;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:show-approved-comments')->only(['index']);
        $this->middleware('can:show-unapproved-comments')->only(['unapproved']);
        $this->middleware('can:edit-comment')->only(['edit', 'updateComment']);
        $this->middleware('can:approved-comment')->only(['update']);
        $this->middleware('can:delete-comment')->only(['destroy']);
    }

    public function index()
    {
        $comments = Comment::query();

        if ($keyword = request('search')) {
            $comments->where(function ($query) use ($keyword) {
                $query->where('comment', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('user', function ($query) use ($keyword) {
                        $query->where('name', 'LIKE', "%{$keyword}%");
                    })
                    ->orWhereHasMorph(
                        'commentable',
                        [Product::class],
                        function ($query) use ($keyword) {
                            $query->where('title', 'LIKE', "%{$keyword}%");
                        }
                    );
            });
        }

        $comments = $comments->whereApproved(1)
            ->with('parent')
            ->latest()
            ->paginate(20);

        return view('admin.comments.all', compact('comments'));
    }

    public function unapproved()
    {
        $comments = Comment::whereApproved(0)
            ->with('parent')
            ->latest()
            ->paginate(20);

        return view('admin.comments.unapproved', compact('comments'));
    }

    public function edit(Comment $comment)
    {
        return view('admin.comments.edit', compact('comment'));
    }

    public function updateComment(Request $request, Comment $comment)
    {
        $validData = $request->validate([
            'comment' => 'required',
        ]);

        if (!$request->has('approve')) {
            $comment->approved = 0;
        }

        $comment->update($validData);

        Alert::success('نظر شما با موفقیت ویرایش شد');

        return redirect()->route('admin.comments.index');
    }

    public function update(Request $request, Comment $comment)
    {
        $comment->update(['approved' => 1]);

        Alert::success('نظر موردنظر تایید شد');

        return back();
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        Alert::success('نظر شما با موفقیت حذف شد');

        return back();
    }
}
