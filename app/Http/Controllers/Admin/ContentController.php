<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContentController extends Controller
{
    protected array $types = [
        'pages' => CmsPage::class,
        'posts' => BlogPost::class,
        'faqs' => Faq::class,
        'testimonials' => Testimonial::class,
    ];

    public function index(string $type)
    {
        abort_unless(isset($this->types[$type]), 404);

        $items = match ($type) {
            'pages' => CmsPage::latest()->paginate(15),
            'posts' => BlogPost::latest()->paginate(15),
            'faqs' => Faq::orderBy('sort_order')->paginate(15),
            'testimonials' => Testimonial::orderBy('sort_order')->paginate(15),
        };

        return view('admin.content.index', compact('items', 'type'));
    }

    public function create(string $type)
    {
        abort_unless(isset($this->types[$type]), 404);

        return view('admin.content.form', ['item' => null, 'type' => $type]);
    }

    public function store(Request $request, string $type, ActivityLogger $logger)
    {
        abort_unless(isset($this->types[$type]), 404);

        $model = $this->types[$type];
        $data = $this->validated($request, $type);
        $data['user_id'] = $type === 'posts' ? auth()->id() : null;

        $item = $model::create($data);
        $logger->log("platform.content.{$type}.created", "{$type} item created", $item);

        return redirect()->route('admin.content.index', $type)->with('success', ucfirst($type).' item created.');
    }

    public function edit(string $type, int $id)
    {
        abort_unless(isset($this->types[$type]), 404);
        $item = $this->types[$type]::findOrFail($id);

        return view('admin.content.form', compact('item', 'type'));
    }

    public function update(Request $request, string $type, int $id, ActivityLogger $logger)
    {
        abort_unless(isset($this->types[$type]), 404);
        $item = $this->types[$type]::findOrFail($id);

        $data = $this->validated($request, $type);
        if ($type === 'posts' && blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        $item->update($data);
        $logger->log("platform.content.{$type}.updated", "{$type} item updated", $item);

        return redirect()->route('admin.content.index', $type)->with('success', ucfirst($type).' item updated.');
    }

    public function destroy(string $type, int $id, ActivityLogger $logger)
    {
        abort_unless(isset($this->types[$type]), 404);
        $item = $this->types[$type]::findOrFail($id);
        $logger->log("platform.content.{$type}.deleted", "{$type} item deleted", $item);
        $item->delete();

        return back()->with('success', ucfirst($type).' item deleted.');
    }

    protected function validated(Request $request, string $type): array
    {
        return match ($type) {
            'pages' => tap($request->validate([
                'title' => ['required', 'string', 'max:190'],
                'slug' => ['required', 'string', 'max:190', 'alpha_dash', Rule::unique('cms_pages', 'slug')->ignore($request->route('id'))],
                'content' => ['required', 'string'],
                'meta_title' => ['nullable', 'string', 'max:190'],
                'meta_description' => ['nullable', 'string', 'max:255'],
            ]), fn (&$data) => $data += [
                'is_published' => $request->boolean('is_published'),
                'show_in_footer' => $request->boolean('show_in_footer'),
            ]),
            'posts' => tap($request->validate([
                'title' => ['required', 'string', 'max:190'],
                'slug' => ['nullable', 'string', 'max:190', 'alpha_dash', Rule::unique('blog_posts', 'slug')->ignore($request->route('id'))],
                'category' => ['nullable', 'string', 'max:60'],
                'excerpt' => ['nullable', 'string', 'max:500'],
                'body' => ['required', 'string'],
                'status' => ['required', Rule::in(['draft', 'published'])],
                'published_at' => ['nullable', 'date'],
                'meta_title' => ['nullable', 'string', 'max:190'],
                'meta_description' => ['nullable', 'string', 'max:255'],
            ]), function (&$data) {
                $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : null;
                $data['published_at'] = $data['status'] === 'published'
                    ? ($data['published_at'] ?? now())
                    : $data['published_at'];
            }),
            'faqs' => tap($request->validate([
                'question' => ['required', 'string', 'max:255'],
                'answer' => ['required', 'string'],
                'category' => ['nullable', 'string', 'max:60'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
            ]), fn (&$data) => $data += [
                'is_published' => $request->boolean('is_published'),
                'sort_order' => $data['sort_order'] ?? 0,
            ]),
            'testimonials' => tap($request->validate([
                'name' => ['required', 'string', 'max:120'],
                'role' => ['nullable', 'string', 'max:120'],
                'company' => ['nullable', 'string', 'max:120'],
                'content' => ['required', 'string', 'max:1000'],
                'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
            ]), fn (&$data) => $data += [
                'is_published' => $request->boolean('is_published'),
                'rating' => $data['rating'] ?? 5,
                'sort_order' => $data['sort_order'] ?? 0,
            ]),
        };
    }
}
