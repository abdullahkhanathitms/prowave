<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\PortfolioProject;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProWaveWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_primary_corporate_pages_render_successfully(): void
    {
        $routes = [
            route('home'),
            route('about'),
            route('services.index'),
            route('portfolio.index'),
            route('clients.index'),
            route('contact.index'),
            route('sitemap'),
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertOk();
        }
    }

    public function test_homepage_displays_brand_positioning_services_and_featured_projects(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Technology That Moves Your Business')
            ->assertSee('Turning Business Challenges Into Smart Solutions.')
            ->assertSee('Custom Software Development')
            ->assertSee('ERP Development')
            ->assertSee('Web Application Development')
            ->assertSee('Mobile Application Development')
            ->assertDontSee('Supporting Digital, Design &amp; Technical Services', false)
            ->assertDontSee('Domain Experience Across Key Business Sectors.')
            ->assertDontSee('From Your Idea to a Working Solution.')
            ->assertDontSee('Organizations Powered by ProWave Systems.')
            ->assertSee('Hilal Foods')
            ->assertSee('Trend Hub Store')
            ->assertSee('Wijdan Exclusive Store')
            ->assertSee('Memon Nimco Sweets & Bakers')
            ->assertSee('Dr. Noor Ul Ain')
            ->assertSee('What Our Clients Say')
            ->assertSee('Frequently Asked Questions')
            ->assertSee('What types of software does ProWave Technologies develop?')
            ->assertSee('How can I start a project with ProWave Technologies?')
            ->assertSee('project-row--reversed');
    }

    public function test_all_seeded_service_detail_pages_are_accessible(): void
    {
        $services = Service::all();

        $this->assertGreaterThanOrEqual(20, $services->count());

        foreach ($services as $service) {
            $this->get(route('services.show', $service->slug))
                ->assertOk()
                ->assertSee($service->title);
        }
    }

    public function test_all_seeded_portfolio_detail_pages_and_category_filters_work(): void
    {
        $projects = PortfolioProject::all();

        $this->assertGreaterThanOrEqual(10, $projects->count());

        foreach ($projects as $project) {
            $this->get(route('portfolio.show', $project->slug))
                ->assertOk()
                ->assertSee($project->title);
        }

        $this->get(route('portfolio.index', ['category' => 'distribution']))
            ->assertOk()
            ->assertSee('Hilal Foods')
            ->assertSee('Coca-Cola Distribution');
    }

    public function test_unpublished_project_returns_not_found(): void
    {
        $project = PortfolioProject::factory()->create([
            'is_published' => false,
        ]);

        $this->get(route('portfolio.show', $project->slug))->assertNotFound();
    }

    public function test_clients_page_lists_confirmed_and_editable_clients(): void
    {
        $response = $this->get(route('clients.index'));

        $response->assertOk()
            ->assertSee('Trusted Partnerships. Meaningful Results.')
            ->assertSee('Hilal Foods')
            ->assertSee('Trend Hub Store')
            ->assertSee('Al Madina')
            ->assertSee('Sony')
            ->assertSee('Software Bin Sultan');
    }

    public function test_contact_form_validates_and_stores_inquiry_in_database(): void
    {
        $invalidResponse = $this->from(route('contact.index'))
            ->post(route('contact.store'), [
                'full_name' => '',
                'email' => 'not-an-email',
                'phone' => '',
                'required_service' => '',
                'project_description' => 'short',
            ]);

        $invalidResponse->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors([
                'full_name',
                'email',
                'phone',
                'required_service',
                'project_description',
            ]);

        $validResponse = $this->post(route('contact.store'), [
            'full_name' => 'Bilal Qureshi',
            'email' => 'bilal@example.com',
            'phone' => '+92 300 1234567',
            'company_name' => 'Qureshi Traders',
            'required_service' => 'ERP Development',
            'budget' => 'Standard Business Solution',
            'project_description' => 'We need an ERP system for order booking, inventory, and distributor recovery tracking.',
        ]);

        $validResponse->assertRedirect(route('contact.index'))
            ->assertSessionHas('inquiry_success');

        $this->assertDatabaseHas('contact_inquiries', [
            'full_name' => 'Bilal Qureshi',
            'email' => 'bilal@example.com',
            'required_service' => 'ERP Development',
            'status' => 'new',
        ]);
    }

    public function test_all_seeded_asset_files_exist_on_disk(): void
    {
        $this->assertFileExists(public_path('assets/images/prowave-logo.jpg'));
        $this->assertFileExists(public_path('assets/css/prowave.css'));
        $this->assertFileExists(public_path('assets/js/prowave.js'));

        foreach (PortfolioProject::all() as $project) {
            $this->assertFileExists(public_path($project->cover_image));
            foreach ($project->gallery_images ?? [] as $img) {
                $this->assertFileExists(public_path($img));
            }
        }

        foreach (Client::all() as $client) {
            if ($client->logo) {
                $this->assertFileExists(public_path($client->logo));
            }
        }
    }
}
