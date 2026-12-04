<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use Database\Seeders\CmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPlatform;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use InteractsWithPlatform, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlans();
        $this->seed(CmsSeeder::class);
    }

    public function test_public_marketing_pages_render(): void
    {
        foreach ([
            'home', 'features', 'solutions', 'about', 'pricing', 'faq',
            'contact', 'blog.index', 'terms', 'privacy', 'refund.policy', 'cookie.policy',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_published_blog_post_can_be_viewed(): void
    {
        $post = BlogPost::published()->firstOrFail();

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_unpublished_blog_post_is_not_publicly_visible(): void
    {
        $post = BlogPost::create([
            'title' => 'Draft post',
            'slug' => 'draft-post',
            'body' => '<p>Draft</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('blog.show', $post))->assertNotFound();
    }

    public function test_contact_form_stores_a_message(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Prospective Customer',
            'email' => 'prospect@example.test',
            'phone' => '+1 555 0101',
            'subject' => 'Pricing question',
            'message' => 'I would like to know more about the Business plan and onboarding.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'prospect@example.test',
            'subject' => 'Pricing question',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_legal_page_that_does_not_exist_returns_404(): void
    {
        $this->get('/privacy')->assertOk();

        // Route only exposes known slugs, so an unknown path is a 404.
        $this->get('/legal/do-not-exist')->assertNotFound();
    }
}
