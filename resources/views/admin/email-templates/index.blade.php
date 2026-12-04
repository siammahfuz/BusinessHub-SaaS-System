@extends('layouts.admin')

@section('title', 'Email templates')
@section('heading', 'Email templates')

@section('content')
<x-page-header title="Email templates" subtitle="Transactional emails sent by the platform">
    <span class="badge badge-soft-primary align-self-center">{{ $templates->count() }} templates</span>
</x-page-header>

<div class="card">
    @if ($templates->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Template</th><th>Key</th><th>Subject</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($templates as $template)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $template->name }}</div>
                            <div class="text-muted small">Updated {{ format_date($template->updated_at) }}</div>
                        </td>
                        <td><code class="small">{{ $template->key }}</code></td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($template->subject, 60) }}</td>
                        <td><span class="badge badge-soft-{{ $template->is_active ? 'success' : 'secondary' }}">{{ $template->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.email-templates.edit', $template) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <x-empty icon="bi-envelope-paper" title="No email templates" message="Templates are seeded with the platform. Re-run the CMS seeder to restore defaults." />
    @endif
</div>

<div class="alert alert-info small mt-3">
    <i class="bi bi-info-circle me-1"></i>
    Use placeholders like <code>@{{ name }}</code>, <code>@{{ platform }}</code> and <code>@{{ url }}</code> in the subject or body. They are replaced when the email is sent.
</div>
@endsection
