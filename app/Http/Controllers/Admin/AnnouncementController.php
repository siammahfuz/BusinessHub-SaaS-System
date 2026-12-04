<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')->latest()->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => null]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        $data['published_at'] = $data['is_published'] ? now() : null;

        $announcement = Announcement::create($data);
        $logger->log('platform.announcement.created', "Announcement {$announcement->title} created", $announcement);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement created.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement, ActivityLogger $logger)
    {
        $data = $this->validated($request);
        $data['published_at'] = $data['is_published'] ? ($announcement->published_at ?? now()) : null;

        $announcement->update($data);
        $logger->log('platform.announcement.updated', "Announcement {$announcement->title} updated", $announcement);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement, ActivityLogger $logger)
    {
        $logger->log('platform.announcement.deleted', "Announcement {$announcement->title} deleted", $announcement);
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'body' => ['required', 'string', 'max:10000'],
            'audience' => ['required', Rule::in(['all', 'tenants', 'platform'])],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
