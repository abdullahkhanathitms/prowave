<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@prowavetechnologies.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('New Inquiries');
    }

    public function test_admin_can_crud_service_and_it_appears_on_public_site(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'AI Workflow Automation',
                'category' => 'Software Development',
                'icon' => 'cpu',
                'short_description' => 'Automated enterprise workflows.',
                'full_description' => 'Full description for AI workflow automation.',
                'our_solution' => 'Custom integration pipeline.',
                'business_challenges_text' => "Manual approvals\nSlow handoffs",
                'key_features_text' => "Event triggers\nAudit trail",
                'benefits_text' => 'Saves 20 hours per week',
                'is_published' => '1',
                'is_primary' => '1',
                'sort_order' => 99,
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('title', 'AI Workflow Automation')->firstOrFail();

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('AI Workflow Automation');

        $this->get(route('contact.index'))
            ->assertOk()
            ->assertSee('AI Workflow Automation');

        $this->actingAs($admin)
            ->put(route('admin.services.update', $service), [
                'title' => 'AI Workflow Automation Pro',
                'category' => 'Software Development',
                'icon' => 'cpu',
                'short_description' => 'Updated short description.',
                'full_description' => 'Updated full description.',
                'is_published' => '1',
                'sort_order' => 99,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'AI Workflow Automation Pro',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $service->fresh()))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_public_contact_submission_shows_in_admin_backend_and_status_can_be_updated(): void
    {
        $this->post(route('contact.store'), [
            'full_name' => 'Bilal Ahmed',
            'email' => 'bilal@example.com',
            'phone' => '+92 300 1234567',
            'company_name' => 'Ahmed Traders',
            'required_service' => 'ERP Development',
            'budget' => '$5,000 - $10,000',
            'project_description' => 'We need a multi-branch ERP system.',
        ])->assertRedirect(route('contact.index'));

        $inquiry = ContactInquiry::query()->where('email', 'bilal@example.com')->firstOrFail();
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.inquiries.index'))
            ->assertOk()
            ->assertSee('Bilal Ahmed')
            ->assertSee('Ahmed Traders');

        $this->actingAs($admin)
            ->get(route('admin.inquiries.show', $inquiry))
            ->assertOk()
            ->assertSee('We need a multi-branch ERP system.');

        $this->actingAs($admin)
            ->patch(route('admin.inquiries.status', $inquiry), ['status' => 'resolved'])
            ->assertRedirect();

        $this->assertDatabaseHas('contact_inquiries', [
            'id' => $inquiry->id,
            'status' => 'resolved',
        ]);
    }

    public function test_admin_can_manage_projects_categories_clients_testimonials_faqs_and_settings(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $category = ProjectCategory::query()->firstOrFail();
        $client = Client::query()->firstOrFail();

        // Portfolio Project
        $this->actingAs($admin)
            ->get(route('admin.projects.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.projects.store'), [
                'title' => 'NextGen Inventory Suite',
                'category_id' => $category->id,
                'client_id' => $client->id,
                'short_description' => 'Real-time stock control.',
                'full_description' => 'Full case study for NextGen Inventory Suite.',
                'is_published' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('portfolio_projects', ['title' => 'NextGen Inventory Suite']);

        // Testimonial & FAQ
        $this->actingAs($admin)
            ->post(route('admin.testimonials.store'), [
                'author' => 'Zainab Tariq',
                'organization' => 'Tariq Logistics',
                'quote' => 'ProWave transformed our dispatch operations.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->actingAs($admin)
            ->post(route('admin.faqs.store'), [
                'question' => 'Do you offer SLA support?',
                'answer' => 'Yes, we provide dedicated SLA support plans.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.faqs.index'));

        // Site Settings
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'company_name' => 'ProWave Technologies',
                'tagline' => 'Your Vision. Our Technology.',
                'secondary_tagline' => 'Building Smarter Businesses Through Technology.',
                'contact_email' => 'hello@prowavetechnologies.com',
                'contact_phone' => '+92 311 9999999',
                'contact_address' => 'Lahore, Pakistan',
                'office_hours' => 'Mon - Sat · 9 AM - 6 PM',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Zainab Tariq')
            ->assertSee('Do you offer SLA support?')
            ->assertSee('hello@prowavetechnologies.com');
    }
}
