<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $filter = (string) $request->query('filter', 'all');

        $messages = Message::query()
            ->when($filter === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($filter === 'read', fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
            'read' => Message::where('is_read', true)->count(),
        ];

        return view('admin.messages.index', compact('messages', 'counts', 'filter'));
    }

    public function show(Message $message)
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function toggleRead(Message $message)
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with(
            'success',
            'Message marked as '.($message->is_read ? 'read' : 'unread').'.'
        );
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message was deleted.');
    }
}
