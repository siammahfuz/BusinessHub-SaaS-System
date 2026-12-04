<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\SupportReply;
use App\Models\SupportTicket;
use App\Services\ActivityLogger;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $tenant = app(TenantManager::class)->tenant();
        $canSeeAll = $this->canSeeAllTickets();

        $tickets = SupportTicket::query()
            ->with(['user'])
            ->withCount('replies')
            ->where('tenant_id', $tenant->id)
            ->when(! $canSeeAll, fn ($q) => $q->where('user_id', auth()->id()))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('last_reply_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('tenant.support.index', compact('tickets', 'canSeeAll'));
    }

    public function create()
    {
        return view('tenant.support.create', [
            'categories' => config('businesshub.ticket_categories'),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        $data = $request->validate([
            'category' => ['required', 'string', Rule::in(config('businesshub.ticket_categories'))],
            'subject' => ['required', 'string', 'max:190'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $ticket = SupportTicket::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'ticket_no' => 'TKT-'.Str::upper(Str::random(8)),
            'category' => $data['category'],
            'subject' => $data['subject'],
            'priority' => $data['priority'],
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
            'is_staff' => false,
        ]);

        $logger->log('support.created', "Support ticket {$ticket->ticket_no} opened", $ticket);

        return redirect()->route('tenant.support.show', $ticket)->with('success', 'Your support ticket has been created.');
    }

    public function show(SupportTicket $ticket)
    {
        $this->authorizeTicket($ticket);
        $ticket->load(['replies.user']);

        return view('tenant.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket, ActivityLogger $logger)
    {
        $this->authorizeTicket($ticket);
        abort_if($ticket->status === 'closed', 422, 'This ticket is closed.');

        $data = $request->validate(['message' => ['required', 'string', 'min:2', 'max:5000']]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $data['message'],
            'is_staff' => false,
        ]);

        $ticket->update([
            'last_reply_at' => now(),
            'status' => $ticket->status === 'resolved' ? 'open' : $ticket->status,
        ]);

        $logger->log('support.reply', "Reply added to ticket {$ticket->ticket_no}", $ticket);

        return back()->with('success', 'Reply sent.');
    }

    public function close(SupportTicket $ticket, ActivityLogger $logger)
    {
        $this->authorizeTicket($ticket);
        $ticket->update(['status' => 'closed', 'closed_at' => now()]);
        $logger->log('support.closed', "Ticket {$ticket->ticket_no} closed", $ticket);

        return back()->with('success', 'Ticket closed.');
    }

    protected function authorizeTicket(SupportTicket $ticket): void
    {
        $tenant = app(TenantManager::class)->tenant();
        abort_unless((int) $ticket->tenant_id === (int) $tenant->id, 404);

        if (! $this->canSeeAllTickets()) {
            abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);
        }
    }

    protected function canSeeAllTickets(): bool
    {
        return auth()->user()?->hasAnyPermission(['settings.manage', 'users.manage']) ?? false;
    }
}
