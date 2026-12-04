@extends('layouts.admin')

@section('title', 'Announcements')
@section('heading', 'Announcements')

@section('content')
<x-page-header title="Announcements" subtitle="Broadcast messages to tenants and platform staff">
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New announcement</a>
</x-page-header>

<div class="card">
    @if ($announcements->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Title</th><th>Audience</th><th>Author</th><th>Published</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($announcements as $announcement)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $announcement->title }}</div>
                            <div class="text-muted small text-truncate" style="max-width:420px;">{{ \Illuminate\Support\Str::limit($announcement->body, 90) }}</div>
                        </td>
                        <td class="small text-capitalize">{{ $announcement->audience }}</td>
                        <td class="small">{{ $announcement->author?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ format_date($announcement->published_at) }}</td>
                        <td><span class="badge badge-soft-{{ $announcement->is_published ? 'success' : 'secondary' }}">{{ $announcement->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $announcements->links() }}</div>
    @else
        <x-empty icon="bi-megaphone" title="No announcements" message="Create an announcement to notify tenants about updates or maintenance." />
    @endif
</div>
@endsection
