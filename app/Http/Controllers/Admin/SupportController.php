<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportReply;
use App\Models\SupportTicket;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $tickets = SupportTicket::query()
            ->with(['tenant', 'user'])
            ->withCount('replies')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('ticket_no', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))
            ->latest('last_reply_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'resolved' => SupportTicket::where('status', 'resolved')->count(),
            'urgent' => SupportTicket::where('priority', 'urgent')->whereNotIn('status', ['closed', 'resolved'])->count(),
        ];

        return view('admin.support.index', compact('tickets', 'summary'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['tenant', 'user', 'replies.user']);

        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket, ActivityLogger $logger)
    {
        abort_if($ticket->status === 'closed', 422, 'This ticket is closed.');

        $data = $request->validate(['message' => ['required', 'string', 'min:2', 'max:5000']]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
            'is_staff' => true,
        ]);

        $ticket->update([
            'last_reply_at' => now(),
            'status' => $ticket->status === 'open' ? 'in_progress' : $ticket->status,
        ]);

        $logger->log('platform.support.reply', "Staff reply added to ticket {$ticket->ticket_no}", $ticket);

        return back()->with('success', 'Reply sent to the customer.');
    }

    public function status(Request $request, SupportTicket $ticket, ActivityLogger $logger)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
        ]);

        $ticket->update([
            'status' => $data['status'],
            'closed_at' => in_array($data['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        $logger->log('platform.support.status', "Ticket {$ticket->ticket_no} set to {$data['status']}", $ticket);

        return back()->with('success', 'Ticket status updated.');
    }
}
