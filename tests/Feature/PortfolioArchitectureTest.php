<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioArchitectureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure seeder data is present
        $this->seed();
    }

    public function test_portfolio_homepage_renders_successfully(): void
    {
        // Test English locale
        $responseEn = $this->withSession(['locale' => 'en'])->get(route('portfolio.index'));
        $responseEn->assertStatus(200);
        $responseEn->assertSee('ARCH. LAYLA AL-MANSOUR');
        $responseEn->assertSee('Horizon Japandi Residence');
        $responseEn->assertSee('Request Architectural Consultation');

        // Test Arabic locale
        $responseAr = $this->withSession(['locale' => 'ar'])->get(route('portfolio.index'));
        $responseAr->assertStatus(200);
        $responseAr->assertSee('إرسال طلب الاستشارة المعمارية');
        $responseAr->assertSee('dir="rtl"', false);
    }

    public function test_project_deep_dive_page_renders_with_meta_and_slider(): void
    {
        $project = Project::where('slug', 'horizon-japandi-residence')->firstOrFail();

        // English test
        $responseEn = $this->withSession(['locale' => 'en'])->get(route('portfolio.project', $project));
        $responseEn->assertStatus(200);
        $responseEn->assertSee($project->title);
        $responseEn->assertSee('580 m²');
        $responseEn->assertSee('Palm Hills, New Cairo');
        $responseEn->assertSee('Before & After Execution Split Screen');
        $responseEn->assertSee('Direct WhatsApp Project Inquiry');

        // Arabic test
        $responseAr = $this->withSession(['locale' => 'ar'])->get(route('portfolio.project', $project));
        $responseAr->assertStatus(200);
        $responseAr->assertSee('شاشة مقارنة تفاعلية: قبل وبعد التنفيذ', false);
    }

    public function test_client_consultation_inquiry_submission(): void
    {
        $payload = [
            'name' => 'Eng. Omar Mostafa',
            'phone' => '+201012398765',
            'email' => 'omar@example.com',
            'space_type' => 'Private Villa',
            'approx_area' => '450 m²',
            'budget_range' => '$90,000',
            'message' => 'Looking for complete turnkey fit-out in Marassi.',
        ];

        $response = $this->post(route('portfolio.inquiry.store'), $payload);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Eng. Omar Mostafa',
            'phone' => '+201012398765',
        ]);
    }

    public function test_download_portfolio_pdf_endpoint(): void
    {
        $response = $this->get(route('portfolio.profile.download'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@portfolio.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_dashboard_renders(): void
    {
        $user = \App\Models\User::firstOrFail();
        $responseEn = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.dashboard'));
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Portfolio Projects');
        $responseEn->assertSee('New Inquiries');

        $responseAr = $this->actingAs($user)->withSession(['locale' => 'ar'])->get(route('admin.dashboard'));
        $responseAr->assertStatus(200);
        $responseAr->assertSee('المشاريع المعمارية');
        $responseAr->assertSee('dir="rtl"', false);
    }

    public function test_admin_projects_crud_screens(): void
    {
        $user = \App\Models\User::firstOrFail();
        $response = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.projects.index'));
        $response->assertStatus(200);

        $responseCreate = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.projects.create'));
        $responseCreate->assertStatus(200);
        $responseCreate->assertSee('Add New Architectural Work');

        $project = Project::firstOrFail();
        $responseEdit = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.projects.edit', $project));
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee('Project Identity & Parameters', false);
    }

    public function test_admin_project_status_toggles(): void
    {
        $user = \App\Models\User::firstOrFail();
        $project = Project::firstOrFail();
        $originalStatus = $project->is_published;

        $response = $this->actingAs($user)->postJson(route('admin.projects.toggle-status', $project));
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'is_published' => !$originalStatus,
        ]);
    }

    public function test_admin_inquiries_inbox(): void
    {
        $user = \App\Models\User::firstOrFail();
        $response = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.inquiries.index'));
        $response->assertStatus(200);
        $response->assertSee('Leads & Inquiries');

        $inquiry = Inquiry::firstOrFail();
        $patchResponse = $this->actingAs($user)->patchJson(route('admin.inquiries.update-status', $inquiry), [
            'status' => 'contacted',
        ]);
        $patchResponse->assertStatus(200);
        $patchResponse->assertJson(['status' => 'contacted']);
    }

    public function test_admin_settings_screen(): void
    {
        $user = \App\Models\User::firstOrFail();
        $responseEn = $this->actingAs($user)->withSession(['locale' => 'en'])->get(route('admin.settings.index'));
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Architectural Identity & Bio');

        $responseAr = $this->actingAs($user)->withSession(['locale' => 'ar'])->get(route('admin.settings.index'));
        $responseAr->assertStatus(200);
        $responseAr->assertSee('الهوية المعمارية والنبذة التعريفية');
    }

    public function test_language_switch_route(): void
    {
        $response = $this->get(route('lang.switch', 'en'));
        $response->assertSessionHas('locale', 'en');

        $responseAr = $this->get(route('lang.switch', 'ar'));
        $responseAr->assertSessionHas('locale', 'ar');
    }
}
