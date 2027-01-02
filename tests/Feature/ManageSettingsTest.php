<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_manage_settings(): void
    {
        $response = $this->get('/admin/manage-settings');
        $response->assertRedirect('/admin/login');
    }

    public function test_authenticated_user_can_access_manage_settings(): void
    {
        $this->seed(SettingSeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/manage-settings');
        $response->assertSuccessful();
        $response->assertSee('Homepage Settings');
        $response->assertSee('Brand');
        $response->assertSee('Brand &amp; Page Theme Colors', false);
        $response->assertSee('Primary Color (Dark Navy Base)');
        $response->assertSee('Reset to Logo Defaults');
        $response->assertSee('Hero');
        $response->assertSee('About');
        $response->assertSee('Process');
        $response->assertSee('Team');
        $response->assertSee('Quote/CTA');
        $response->assertSee('Subpage Banners');
        $response->assertSee('Network & Partner');
        $response->assertSee('Contact');
        $response->assertSee('Footer');
        $response->assertSee('SEO');
        $response->assertSee('Hero Slide 1 (Primary)');
        $response->assertSee('Hero Slide 2');
        $response->assertSee('Hero Slide 3');
    }

    public function test_can_save_settings_via_livewire(): void
    {
        $this->seed(SettingSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user);

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'company_name' => 'Adorn Trading PLC Updated',
                'tagline' => 'Design. Source. Deliver. Better.',
                'hero_card_1' => 'Custom Hero Solution Card',
                'about_check_1_title' => 'Custom Architecture Planning',
                'about_check_1_text' => 'Custom description for checklist 1',
                'solutions_partner_title' => 'Custom Partner Card Journey',
                'network_card_1_title' => 'Addis HQ',
                'portfolio_heading' => 'SIGNATURE PROJECTS',
                'products_heading' => 'COLLECTIONS',
                'footer_cta_title' => 'BUILD YOUR DREAM HOME',
                'social_instagram' => 'https://instagram.com/adorntrading',
                'color_primary' => '#0a2540',
                'color_secondary' => '#06182c',
                'color_accent' => '#f59e0b',
                'color_highlight' => '#e11d48',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('settings', [
            'id' => 1,
            'company_name' => 'Adorn Trading PLC Updated',
            'tagline' => 'Design. Source. Deliver. Better.',
            'hero_card_1' => 'Custom Hero Solution Card',
            'about_check_1_title' => 'Custom Architecture Planning',
            'about_check_1_text' => 'Custom description for checklist 1',
            'solutions_partner_title' => 'Custom Partner Card Journey',
            'network_card_1_title' => 'Addis HQ',
            'portfolio_heading' => 'SIGNATURE PROJECTS',
            'products_heading' => 'COLLECTIONS',
            'footer_cta_title' => 'BUILD YOUR DREAM HOME',
            'social_instagram' => 'https://instagram.com/adorntrading',
            'color_primary' => '#0a2540',
            'color_secondary' => '#06182c',
            'color_accent' => '#f59e0b',
            'color_highlight' => '#e11d48',
        ]);
    }
}
