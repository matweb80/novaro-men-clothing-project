<?php

namespace Modules\Contact\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Contact\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(10);

        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact(
            'messages',
            'unreadCount'
        ));
    }

    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);

        $message->update(['is_read' => true]);

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $validated = $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        $message = ContactMessage::findOrFail($id);

        $message->update([
            'reply' => $validated['reply'],
        ]);

        return back()->with(
            'success',
            'پاسخ شما ارسال و ذخیره شد.'
        );
    }
}
