<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $messages = ContactMessage::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%"));
            })
            ->when($request->filled('read'), fn ($q) => $q->where('is_read', $request->boolean('read')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $unread = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unread'));
    }

    public function show(ContactMessage $message)
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function read(ContactMessage $message)
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with('success', 'Message marked as '.($message->is_read ? 'read' : 'unread').'.');
    }

    public function destroy(ContactMessage $message, ActivityLogger $logger)
    {
        $logger->log('platform.message.deleted', "Contact message from {$message->name} deleted", $message);
        $message->delete();

        return back()->with('success', 'Message deleted.');
    }
}
