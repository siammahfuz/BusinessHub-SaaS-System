<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\CmsPage;
use App\Models\EmailTemplate;
use App\Models\Faq;
use App\Models\SystemSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['platform_name', 'BusinessHub', 'general'],
            ['tagline', 'Run your entire business from one beautiful workspace.', 'general'],
            ['support_email', 'support@businesshub.test', 'contact'],
            ['sales_email', 'sales@businesshub.test', 'contact'],
            ['contact_phone', '+1 (555) 019-2830', 'contact'],
            ['contact_address', '120 Market Street, Suite 400, San Francisco, CA 94105', 'contact'],
            ['footer_about', 'BusinessHub is the all-in-one business management platform for retail, wholesale and service businesses. Sell, stock, account and grow — all in one place.', 'general'],
            ['facebook_url', 'https://facebook.com', 'social'],
            ['twitter_url', 'https://twitter.com', 'social'],
            ['linkedin_url', 'https://linkedin.com', 'social'],
            ['instagram_url', 'https://instagram.com', 'social'],
            ['default_currency', 'USD', 'billing'],
            ['currency_symbol', '$', 'billing'],
            ['grace_period_days', '7', 'billing'],
            ['default_trial_days', '14', 'billing'],
            ['meta_title', 'BusinessHub — All-in-one business management platform', 'seo'],
            ['meta_description', 'Manage sales, purchases, inventory, customers, employees and finances from one secure multi-tenant platform. Start your free 14-day trial today.', 'seo'],
            ['maintenance_mode', '0', 'general'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            SystemSetting::set($key, $value, $group);
        }

        $pages = [
            [
                'slug' => 'about',
                'title' => 'About BusinessHub',
                'meta_title' => 'About BusinessHub — Our mission',
                'meta_description' => 'We build practical software that helps small and medium businesses run smoother, sell more and sleep better.',
                'content' => <<<'HTML'
<p class="lead">We started BusinessHub because too many great businesses were being held back by spreadsheets, disconnected tools and paperwork.</p>
<h2>Our mission</h2>
<p>Give every business — from a single shop to a multi-warehouse distributor — the same calibre of operational software that large enterprises take for granted. No consultants. No six-month rollout. Just a workspace that makes sense from day one.</p>
<h2>What we believe</h2>
<ul>
<li><strong>Clarity beats complexity.</strong> Software should make the next right action obvious.</li>
<li><strong>Your data is yours.</strong> Export anything, any time, without asking permission.</li>
<li><strong>Security is a feature.</strong> Tenant isolation, audit trails and role-based access are built in, not bolted on.</li>
<li><strong>Support should be human.</strong> Real people, quick answers, no ticket ping-pong.</li>
</ul>
<h2>Where we are going</h2>
<p>We are building the operating system for small business: point of sale, inventory, purchasing, accounting, people and customer relationships — connected by default, delightful by design.</p>
HTML,
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms of Service',
                'meta_title' => 'Terms of Service — BusinessHub',
                'meta_description' => 'The terms that govern your use of the BusinessHub platform.',
                'content' => <<<'HTML'
<p class="text-muted">Last updated: January 2026</p>
<h2>1. Agreement</h2>
<p>These Terms of Service ("Terms") govern your access to and use of BusinessHub ("the Service"). By creating an account you agree to these Terms on behalf of yourself and the business you represent.</p>
<h2>2. Accounts</h2>
<p>You are responsible for safeguarding your credentials and for all activity under your workspace. You must provide accurate business information and keep it current. We may suspend accounts that violate these Terms or applicable law.</p>
<h2>3. Subscriptions and billing</h2>
<p>Paid plans are billed in advance on a monthly or yearly cycle. Trials are free for the stated period. Unless cancelled before renewal, subscriptions renew automatically. Prices are exclusive of applicable taxes.</p>
<h2>4. Acceptable use</h2>
<p>You may not use the Service to infringe intellectual property, distribute malware, attempt to breach tenant isolation, or resell access without written permission. We may investigate and act on suspected abuse.</p>
<h2>5. Data ownership</h2>
<p>You own the business data you enter. You grant us a limited licence to store, process and transmit it solely to operate the Service. You can export your data at any time.</p>
<h2>6. Availability</h2>
<p>We work hard to keep the Service available, but it is provided "as is" without warranties of uninterrupted or error-free operation. Planned maintenance is communicated in advance where practical.</p>
<h2>7. Limitation of liability</h2>
<p>To the maximum extent permitted by law, our aggregate liability is limited to the fees you paid in the twelve months preceding a claim. We are not liable for indirect or consequential losses.</p>
<h2>8. Termination</h2>
<p>You may cancel at any time. We may terminate for material breach. On termination, your workspace becomes read-only for 30 days, after which data may be permanently deleted.</p>
<h2>9. Contact</h2>
<p>Questions about these Terms? Email <a href="mailto:legal@businesshub.test">legal@businesshub.test</a>.</p>
HTML,
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'meta_title' => 'Privacy Policy — BusinessHub',
                'meta_description' => 'How BusinessHub collects, uses and protects your data.',
                'content' => <<<'HTML'
<p class="text-muted">Last updated: January 2026</p>
<h2>1. Information we collect</h2>
<p>We collect account information (name, email, business details), billing information processed by our payment providers, usage data, and the business records you choose to store in the platform.</p>
<h2>2. How we use information</h2>
<p>To provide and secure the Service, process payments, send transactional email, provide support, improve the product, and meet legal obligations. We do not sell your personal data.</p>
<h2>3. Tenant isolation</h2>
<p>Each business workspace is logically isolated. Application-level tenant scopes and authorisation checks ensure users only access records belonging to their own workspace.</p>
<h2>4. Cookies</h2>
<p>We use essential cookies for authentication and CSRF protection, and optional analytics cookies to understand product usage. You can control non-essential cookies through your browser.</p>
<h2>5. Data retention</h2>
<p>We retain business data while your account is active and for up to 30 days after cancellation. Billing records may be retained longer where required by law.</p>
<h2>6. Security</h2>
<p>Passwords are hashed with modern algorithms, traffic is encrypted in transit, uploads are validated, and administrative actions are logged. No system is perfectly secure, so we continuously review our controls.</p>
<h2>7. Your rights</h2>
<p>You may request access, correction, export or deletion of your personal data by emailing <a href="mailto:privacy@businesshub.test">privacy@businesshub.test</a>.</p>
<h2>8. Sub-processors</h2>
<p>We use reputable hosting, email and payment providers. A current list is available on request.</p>
HTML,
            ],
            [
                'slug' => 'refund-policy',
                'title' => 'Refund Policy',
                'meta_title' => 'Refund Policy — BusinessHub',
                'meta_description' => 'When and how BusinessHub subscriptions can be refunded.',
                'content' => <<<'HTML'
<h2>Free trials</h2>
<p>Every paid plan begins with a free trial. You will not be charged during the trial, and you can cancel at any time before it ends.</p>
<h2>Monthly subscriptions</h2>
<p>Monthly subscriptions are billed in advance and are generally non-refundable. If you cancel, you retain access until the end of the paid period.</p>
<h2>Yearly subscriptions</h2>
<p>Yearly subscriptions may be refunded on a pro-rata basis within 14 days of purchase, less any payment processing fees, provided the account has not violated our Terms.</p>
<h2>Billing errors</h2>
<p>If you believe you were charged in error, contact us within 30 days and we will investigate promptly. Confirmed errors are refunded in full to the original payment method.</p>
<h2>How to request a refund</h2>
<p>Email <a href="mailto:billing@businesshub.test">billing@businesshub.test</a> with your workspace name, invoice number and reason. We respond within two business days.</p>
HTML,
            ],
            [
                'slug' => 'cookie-policy',
                'title' => 'Cookie Policy',
                'meta_title' => 'Cookie Policy — BusinessHub',
                'meta_description' => 'How BusinessHub uses cookies and similar technologies.',
                'content' => <<<'HTML'
<h2>Essential cookies</h2>
<p>Required for signing in, keeping your session secure and protecting forms against cross-site request forgery. These cannot be disabled.</p>
<h2>Preference cookies</h2>
<p>Remember choices such as dark mode and sidebar state so the interface feels consistent between visits.</p>
<h2>Analytics cookies</h2>
<p>Optional, privacy-respecting measurements that help us understand which features are used and where people get stuck.</p>
<h2>Managing cookies</h2>
<p>You can clear or block cookies in your browser settings. Blocking essential cookies will prevent you from signing in.</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            CmsPage::updateOrCreate(['slug' => $page['slug']], $page + ['is_published' => true, 'show_in_footer' => true]);
        }

        $faqs = [
            ['Is there a free plan?', 'Yes. The Free plan is free forever and includes one user, 50 products and the core sales and purchase workflow. It is a great way to try BusinessHub before upgrading.'],
            ['Can I change plans later?', 'Absolutely. You can upgrade or downgrade from your billing page at any time. Upgrades take effect immediately; downgrades apply at the next renewal.'],
            ['Which payment methods do you support?', 'We support card payments through Stripe, PayPal, SSLCommerz, bKash and Nagad. Bank transfers can be arranged with our billing team and are approved manually.'],
            ['Is my data isolated from other businesses?', 'Yes. BusinessHub uses strict tenant isolation at the application layer. Every query is scoped to your workspace and cross-tenant access is blocked and audited.'],
            ['Do you support multiple warehouses?', 'Yes. Starter plans include two warehouses, Professional includes five, and Business and Enterprise support many more. You can transfer stock between locations with full movement history.'],
            ['Can my accountant use it?', 'Yes. Assign the Accountant role and they get finance, expense and reporting access without administrative permissions.'],
            ['What happens when my trial ends?', 'You receive reminders before the trial ends. If you do not choose a plan, your workspace becomes read-only until you subscribe — your data is never deleted immediately.'],
            ['Can I import my existing products?', 'Yes. Download the CSV export, adjust it in a spreadsheet, and import it back. Existing SKUs are updated and new ones are created.'],
            ['How do I cancel?', 'Open Billing and choose cancel. You keep access until the end of the current billing period and can resume at any time before it ends.'],
            ['Do you offer onboarding help?', 'Business and Enterprise plans include guided onboarding. Every plan has access to our help centre and support team.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::updateOrCreate(['question' => $question], [
                'answer' => $answer,
                'category' => 'General',
                'sort_order' => $i,
                'is_published' => true,
            ]);
        }

        $testimonials = [
            ['Ayesha Rahman', 'Owner', 'Rahman Grocers', 'We replaced three spreadsheets and a paper ledger with BusinessHub. Stock counts that used to take a weekend now take twenty minutes.', 5],
            ['Daniel Okafor', 'Operations Manager', 'Brightline Distribution', 'The purchase and warehouse transfer flow is exactly how our business works. Our team learned it in an afternoon.', 5],
            ['Maria Santos', 'Accountant', 'Santos & Co.', 'Profit and loss, cash flow and customer dues in one place. Month-end closing is finally calm.', 5],
            ['James Whitfield', 'Founder', 'Whitfield Home', 'Support answered on a Sunday and solved my import problem in ten minutes. That is worth the subscription alone.', 5],
            ['Priya Nair', 'Retail Director', 'Nair Lifestyle', 'The POS is fast, the invoice looks professional, and the dashboard tells me what I need before I ask.', 5],
            ['Tobias Klein', 'General Manager', 'Klein Trading', 'Role-based access means my team sees what they need and nothing else. Exactly what we wanted.', 5],
        ];

        foreach ($testimonials as $i => [$name, $role, $company, $content, $rating]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'role' => $role,
                'company' => $company,
                'content' => $content,
                'rating' => $rating,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }

        $posts = [
            [
                'title' => 'Five inventory habits that save small retailers thousands',
                'category' => 'Inventory',
                'excerpt' => 'Stockouts and dead stock are expensive. These five habits make inventory predictable without hiring a consultant.',
                'body' => <<<'HTML'
<p>Inventory is where most small businesses quietly lose money. Not in dramatic ways — in small, repeated ways: a bestseller out of stock for three days, a pallet of packaging that never moves, a supplier invoice that does not match the delivery.</p>
<h2>1. Set reorder points, not gut feelings</h2>
<p>For every active product, define a stock alert level based on how many units you sell in the time it takes to restock. BusinessHub highlights products at or below that level on your dashboard.</p>
<h2>2. Count your bestsellers weekly</h2>
<p>You do not need a full stocktake every week. Count your top twenty products. That is usually where 80% of your margin lives.</p>
<h2>3. Record every movement</h2>
<p>Transfers, returns, damages and samples all change the truth. If a movement is not recorded, your average cost and profit reports drift.</p>
<h2>4. Separate locations early</h2>
<p>If you sell from a shop and store stock at home, treat them as two warehouses from day one. Moving stock between them should be a transfer, not a mystery.</p>
<h2>5. Review dead stock monthly</h2>
<p>Sort products by last sale date. Anything with no movement in 90 days gets a decision: discount it, bundle it, or stop reordering it.</p>
<p>The compounding effect of these habits is enormous. Start with reorder points this week.</p>
HTML,
            ],
            [
                'title' => 'A simple month-end close for businesses without a finance team',
                'category' => 'Finance',
                'excerpt' => 'You do not need a 40-page checklist. You need five repeatable steps and a calm afternoon.',
                'body' => <<<'HTML'
<p>Month-end close has a reputation for being painful. For most small businesses, it can be a two-hour routine if you set it up once.</p>
<h2>Step 1 — Reconcile cash</h2>
<p>Open each cash register and compare the counted balance with the system balance. Investigate any difference the same day; small gaps become habits.</p>
<h2>Step 2 — Clear customer dues</h2>
<p>Review unpaid and partially paid sales. Send reminders, record payments, and flag anything older than your credit terms.</p>
<h2>Step 3 — Match supplier invoices</h2>
<p>Compare purchase totals with supplier statements. Record missing bills now, not next quarter.</p>
<h2>Step 4 — Categorise expenses</h2>
<p>An uncategorised expense is an invisible expense. Assign every receipt to a category so profit and loss tells the truth.</p>
<h2>Step 5 — Read three numbers</h2>
<p>Gross profit, operating expenses and net cash movement. You do not need twenty metrics to run a healthy business.</p>
<p>BusinessHub's finance dashboard calculates all three automatically once your records are current.</p>
HTML,
            ],
            [
                'title' => 'Why tenant isolation matters in a multi-tenant SaaS',
                'category' => 'Engineering',
                'excerpt' => 'Multi-tenancy makes SaaS affordable. Doing it safely is a design decision, not an afterthought.',
                'body' => <<<'HTML'
<p>Every affordable SaaS product is, at some level, sharing infrastructure between customers. The question is not whether to share, but how to prevent one customer from ever seeing another customer's data.</p>
<h2>Defence in depth</h2>
<p>At BusinessHub we use layered isolation: a tenant context resolved from the authenticated user, global Eloquent scopes that filter every query, explicit tenant identifiers on writes, and authorisation checks on every route.</p>
<h2>Test the boundary, not just the feature</h2>
<p>Feature tests that only check the happy path miss the dangerous cases. We write tests that attempt to read and modify another tenant's records and assert that access is denied.</p>
<h2>Audit the exceptions</h2>
<p>Platform staff occasionally need cross-tenant visibility for support. Those actions are permission-gated, logged, and time-bound rather than ambient superpowers.</p>
<p>Isolation is not a feature you ship. It is a property you maintain.</p>
HTML,
            ],
        ];

        foreach ($posts as $i => $post) {
            BlogPost::updateOrCreate(['slug' => str($post['title'])->slug()->toString()], $post + [
                'status' => 'published',
                'published_at' => now()->subDays(($i + 1) * 6),
                'meta_title' => $post['title'],
                'meta_description' => $post['excerpt'],
            ]);
        }

        $templates = [
            ['welcome', 'Welcome email', 'Welcome to {{ platform }}', '<p>Hi {{ name }},</p><p>Welcome to {{ platform }}! Your workspace <strong>{{ business }}</strong> is ready.</p><p><a href="{{ url }}">Open your dashboard</a></p>'],
            ['trial_ending', 'Trial ending reminder', 'Your {{ platform }} trial ends in {{ days }} days', '<p>Hi {{ name }},</p><p>Your trial for {{ business }} ends in {{ days }} days. Choose a plan to keep full access.</p><p><a href="{{ url }}">Choose a plan</a></p>'],
            ['payment_received', 'Payment receipt', 'Payment received — {{ platform }}', '<p>Hi {{ name }},</p><p>We received your payment of {{ amount }} for invoice {{ invoice }}.</p><p>Thank you for your business.</p>'],
            ['invoice_created', 'Invoice notification', 'Invoice {{ invoice }} from {{ platform }}', '<p>Hi {{ name }},</p><p>Invoice {{ invoice }} for {{ amount }} has been issued. You can view it in your billing area.</p>'],
            ['subscription_cancelled', 'Cancellation confirmation', 'Your subscription has been cancelled', '<p>Hi {{ name }},</p><p>Your subscription for {{ business }} has been cancelled. You will keep access until {{ date }}.</p>'],
            ['password_reset', 'Password reset', 'Reset your password', '<p>Hi {{ name }},</p><p>Use the link below to reset your password. It expires in 60 minutes.</p><p><a href="{{ url }}">Reset password</a></p>'],
        ];

        foreach ($templates as [$key, $name, $subject, $body]) {
            EmailTemplate::updateOrCreate(['key' => $key], ['name' => $name, 'subject' => $subject, 'body' => $body, 'is_active' => true]);
        }
    }
}
