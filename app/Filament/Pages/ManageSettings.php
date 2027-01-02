<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Homepage Settings';

    protected static ?string $title = 'Homepage Settings';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.manage-settings';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $setting = Setting::instance();
        $this->form->fill($setting->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model(Setting::instance());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('Brand')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('company_name')
                                        ->label('Company Name')
                                        ->required(),
                                    TextInput::make('short_name')
                                        ->label('Short Name (Watermark & Accent)'),
                                    TextInput::make('tagline')
                                        ->label('Tagline (Header Subtitle & Footer)')
                                        ->columnSpan(2),
                                    FileUpload::make('logo')
                                        ->label('Primary Logo (Header & Footer)')
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding'),
                                    FileUpload::make('secondary_logo')
                                        ->label('Secondary Logo (Hero Overlay)')
                                        ->helperText('Displayed above the main headline on Section 1 (Hero).')
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding'),
                                    FileUpload::make('favicon')
                                        ->label('Favicon')
                                        ->image()
                                        ->disk('public')
                                        ->directory('branding'),
                                ]),

                                Section::make('Brand & Page Theme Colors')
                                    ->description('Configure the primary, secondary, accent, and text colors used across every page. Defaults match the Adorn Trading PLC logo (dark navy blue, amber, coral, and crimson rose).')
                                    ->headerActions([
                                        Action::make('resetThemeColors')
                                            ->label('Reset to Logo Defaults')
                                            ->icon('heroicon-o-arrow-path')
                                            ->color('gray')
                                            ->action(function (): void {
                                                $this->data = array_merge($this->data ?? [], Setting::DEFAULT_COLORS);
                                                $this->form->fill($this->data);

                                                Notification::make()
                                                    ->title('Theme colors reset to Adorn logo defaults. Click "Save Settings" to apply.')
                                                    ->info()
                                                    ->send();
                                            }),
                                    ])
                                    ->schema([
                                        Grid::make(2)->schema([
                                            ColorPicker::make('color_primary')
                                                ->label('Primary Color (Dark Navy Base)')
                                                ->helperText('Main dark sections, navbar tint, and primary dark accents. Default: #042641')
                                                ->default(Setting::DEFAULT_COLORS['color_primary']),
                                            ColorPicker::make('color_secondary')
                                                ->label('Secondary Color (Deep Navy Footer & Banners)')
                                                ->helperText('Footer background, banner bases, and deep dark chrome. Default: #031b2e')
                                                ->default(Setting::DEFAULT_COLORS['color_secondary']),
                                            ColorPicker::make('color_surface')
                                                ->label('Elevated Dark Surface (Mid Navy)')
                                                ->helperText('Project intro band, dark cards, and modal surfaces. Default: #073357')
                                                ->default(Setting::DEFAULT_COLORS['color_surface']),
                                            ColorPicker::make('color_accent')
                                                ->label('Primary Accent (Logo Radiant Amber)')
                                                ->helperText('Nav hover, button fill slides, active dots, and footer contact highlights. Default: #f5a337')
                                                ->default(Setting::DEFAULT_COLORS['color_accent']),
                                            ColorPicker::make('color_accent_secondary')
                                                ->label('Secondary Accent (Logo Sunset Coral)')
                                                ->helperText('Subpage banner titles, active tab underlines, and ribbon starts. Default: #ed9c39')
                                                ->default(Setting::DEFAULT_COLORS['color_accent_secondary']),
                                            ColorPicker::make('color_highlight')
                                                ->label('Logo Highlight Color (Crimson Rose)')
                                                ->helperText('Gradient end on badges, floating quote button, and architectural accents. Default: #d22f49')
                                                ->default(Setting::DEFAULT_COLORS['color_highlight']),
                                            ColorPicker::make('color_light_bg')
                                                ->label('Light Section Background')
                                                ->helperText('Background for light editorial subpages and contact form. Default: #f6f7f9')
                                                ->default(Setting::DEFAULT_COLORS['color_light_bg']),
                                            ColorPicker::make('color_light_text')
                                                ->label('Light Section Text Color')
                                                ->helperText('Headings and primary ink on light subpages. Default: #042641')
                                                ->default(Setting::DEFAULT_COLORS['color_light_text']),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Hero')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Section::make('Hero Slideshow Images (3 Full-Viewport Slides)')
                                    ->description('Upload up to 3 architectural photos for the homepage Section 1 Ken Burns hero slider.')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            FileUpload::make('hero_image')
                                                ->label('Hero Slide 1 (Primary)')
                                                ->image()
                                                ->disk('public')
                                                ->directory('hero'),
                                            FileUpload::make('hero_image_2')
                                                ->label('Hero Slide 2')
                                                ->image()
                                                ->disk('public')
                                                ->directory('hero'),
                                            FileUpload::make('hero_image_3')
                                                ->label('Hero Slide 3')
                                                ->image()
                                                ->disk('public')
                                                ->directory('hero'),
                                        ]),
                                    ]),

                                Section::make('Hero Copy & Actions')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('hero_kicker')
                                                ->label('Hero Kicker')
                                                ->columnSpan(3),
                                            TextInput::make('hero_heading_line1')
                                                ->label('Heading Line 1'),
                                            TextInput::make('hero_heading_line2')
                                                ->label('Heading Line 2'),
                                            TextInput::make('hero_heading_line3')
                                                ->label('Heading Line 3'),
                                            Textarea::make('hero_paragraph')
                                                ->label('Hero Subtitle Paragraph')
                                                ->rows(3)
                                                ->columnSpan(3),
                                            TextInput::make('hero_primary_button_text')
                                                ->label('Primary Button Text'),
                                            TextInput::make('hero_primary_button_link')
                                                ->label('Primary Button Link')
                                                ->placeholder('/products or #products')
                                                ->columnSpan(2),
                                            TextInput::make('hero_secondary_button_text')
                                                ->label('Secondary Button Text'),
                                            TextInput::make('hero_secondary_button_link')
                                                ->label('Secondary Button Link')
                                                ->placeholder('#contact or /contact')
                                                ->columnSpan(2),
                                        ]),
                                    ]),

                                Section::make('Hero Value Pillars')
                                    ->description('4 short highlights displayed beneath the hero CTA buttons.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('hero_card_1')->label('Pillar 1'),
                                            TextInput::make('hero_card_2')->label('Pillar 2'),
                                            TextInput::make('hero_card_3')->label('Pillar 3'),
                                            TextInput::make('hero_card_4')->label('Pillar 4'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('About')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('about_kicker')
                                        ->label('About Page Banner Kicker'),
                                    TextInput::make('about_heading')
                                        ->label('Section 2 & About Page Heading'),
                                    Textarea::make('about_body')
                                        ->label('Section 2 & About Page Body')
                                        ->rows(4)
                                        ->columnSpan(2),
                                    FileUpload::make('about_image')
                                        ->label('Section 2 Background & About Image')
                                        ->helperText('Used as the Section 2 backdrop on the homepage and the hero/feature image on /about.')
                                        ->image()
                                        ->disk('public')
                                        ->directory('about')
                                        ->columnSpan(2),
                                    Section::make('About Capabilities Checklists')
                                        ->description('Displayed on the /about company profile page.')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextInput::make('about_check_1_title')->label('Capability 1 Title'),
                                                TextInput::make('about_check_1_text')->label('Capability 1 Description'),
                                                TextInput::make('about_check_2_title')->label('Capability 2 Title'),
                                                TextInput::make('about_check_2_text')->label('Capability 2 Description'),
                                                TextInput::make('about_check_3_title')->label('Capability 3 Title'),
                                                TextInput::make('about_check_3_text')->label('Capability 3 Description'),
                                            ]),
                                        ])
                                        ->columnSpan(2),
                                ]),
                            ]),

                        Tab::make('Network & Partner')
                            ->icon('heroicon-o-globe-americas')
                            ->schema([
                                Section::make('Section 3: Whole-Home Solutions')
                                    ->description('Heading, copy, button, and background image for Homepage Section 3 and /solutions.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('solutions_partner_title')->label('Solutions Heading')->columnSpan(2),
                                            Textarea::make('solutions_partner_text')->label('Solutions Intro Text')->rows(3)->columnSpan(2),
                                            TextInput::make('solutions_partner_btn_text')->label('Button Label'),
                                            TextInput::make('solutions_partner_btn_link')->label('Button URL / Anchor'),
                                            FileUpload::make('solutions_bg_image')
                                                ->label('Solutions Section & Page Banner Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('banners')
                                                ->columnSpan(2),
                                        ]),
                                    ]),

                                Section::make('Section 5: Global Supply Network')
                                    ->description('Heading, background image, and 4 delivery pillars for Homepage Section 5 and /solutions.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('network_kicker')->label('Eyebrow / Kicker'),
                                            TextInput::make('network_heading')->label('Heading'),
                                            Textarea::make('network_intro')->label('Section Introduction')->rows(3)->columnSpan(2),
                                            FileUpload::make('network_bg_image')
                                                ->label('Section 5 Background Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('banners')
                                                ->columnSpan(2),
                                            TextInput::make('network_card_1_title')->label('Pillar 1 Title (e.g. Ethiopia)'),
                                            TextInput::make('network_card_1_text')->label('Pillar 1 Description'),
                                            TextInput::make('network_card_2_title')->label('Pillar 2 Title (e.g. Global)'),
                                            TextInput::make('network_card_2_text')->label('Pillar 2 Description'),
                                            TextInput::make('network_card_3_title')->label('Pillar 3 Title (e.g. B2B)'),
                                            TextInput::make('network_card_3_text')->label('Pillar 3 Description'),
                                            TextInput::make('network_card_4_title')->label('Pillar 4 Title (e.g. Turnkey)'),
                                            TextInput::make('network_card_4_text')->label('Pillar 4 Description'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Team')
                            ->icon('heroicon-o-users')
                            ->schema([
                                TextInput::make('team_kicker')
                                    ->label('Kicker (Section 4 & /team Banner)'),
                                TextInput::make('team_heading')
                                    ->label('Heading'),
                                Textarea::make('team_intro')
                                    ->label('Intro Text')
                                    ->rows(3),
                                FileUpload::make('team_bg_image')
                                    ->label('Section 4 Background & /team Banner Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('banners'),
                            ]),

                        Tab::make('Process')
                            ->icon('heroicon-o-arrow-path')
                            ->schema([
                                TextInput::make('process_kicker')
                                    ->label('Kicker (Section 7 & /process Banner)'),
                                TextInput::make('process_heading')
                                    ->label('Heading'),
                                Textarea::make('process_intro')
                                    ->label('Intro Text')
                                    ->rows(3),
                                FileUpload::make('process_banner_image')
                                    ->label('/process Page Banner Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('banners'),
                            ]),

                        Tab::make('Quote/CTA')
                            ->icon('heroicon-o-chat-bubble-bottom-center-text')
                            ->schema([
                                Section::make('Section 8 Pre-Footer & Showroom Banner')
                                    ->description('Controls the pre-footer showroom callout on the homepage and the /showroom page banner.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('quote_kicker')
                                                ->label('Kicker'),
                                            TextInput::make('quote_heading')
                                                ->label('Heading'),
                                            Textarea::make('quote_text')
                                                ->label('Banner Text')
                                                ->rows(3)
                                                ->columnSpan(2),
                                            TextInput::make('quote_button_text')
                                                ->label('Button Text'),
                                            TextInput::make('quote_button_link')
                                                ->label('Button Link')
                                                ->placeholder('/contact or #contact'),
                                            FileUpload::make('showroom_bg_image')
                                                ->label('Showroom Pre-Footer & /showroom Banner Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('banners')
                                                ->columnSpan(2),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Subpage Banners')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Products Catalog (/products)')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('products_heading')->label('Banner Heading'),
                                            TextInput::make('products_subtitle')->label('Banner Subtitle'),
                                            FileUpload::make('products_banner_image')
                                                ->label('Products Page Banner Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('banners')
                                                ->columnSpan(2),
                                        ]),
                                    ]),

                                Section::make('Featured Projects (Section 6 & /portfolio)')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('portfolio_heading')->label('Section 6 & Banner Heading'),
                                            TextInput::make('portfolio_subtitle')->label('Section 6 & Banner Subtitle'),
                                            FileUpload::make('portfolio_bg_image')
                                                ->label('Section 6 & /portfolio Banner Image')
                                                ->image()
                                                ->disk('public')
                                                ->directory('banners')
                                                ->columnSpan(2),
                                        ]),
                                    ]),

                                Section::make('Contact Page (/contact)')
                                    ->schema([
                                        FileUpload::make('contact_banner_image')
                                            ->label('Contact Page Banner Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('banners'),
                                    ]),
                            ]),

                        Tab::make('Contact')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('contact_kicker')
                                        ->label('Kicker'),
                                    TextInput::make('contact_heading')
                                        ->label('Form Heading'),
                                    Textarea::make('contact_intro')
                                        ->label('Intro Text')
                                        ->rows(2)
                                        ->columnSpan(2),
                                    TextInput::make('contact_company')
                                        ->label('Company Name'),
                                    TextInput::make('contact_address')
                                        ->label('Address / Location'),
                                    TextInput::make('contact_phone')
                                        ->label('Phone / WhatsApp'),
                                    TextInput::make('contact_email')
                                        ->label('Email')
                                        ->email(),
                                ]),
                            ]),

                        Tab::make('Footer')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextInput::make('footer_cta_title')
                                    ->label('Top Footer CTA Headline')
                                    ->placeholder('START YOUR WHOLE-HOME JOURNEY TODAY'),
                                Textarea::make('footer_about')
                                    ->label('Footer Bottom Description')
                                    ->rows(3),
                                TextInput::make('footer_copyright')
                                    ->label('Copyright Line'),
                                Section::make('Social Media Links')
                                    ->description('Leave blank to hide a social icon in the footer.')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('social_instagram')->label('Instagram URL')->url(),
                                            TextInput::make('social_linkedin')->label('LinkedIn URL')->url(),
                                            TextInput::make('social_facebook')->label('Facebook URL')->url(),
                                            TextInput::make('social_youtube')->label('YouTube URL')->url(),
                                            TextInput::make('social_tiktok')->label('TikTok URL')->url(),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('SEO')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Meta Title'),
                                Textarea::make('meta_description')
                                    ->label('Meta Description')
                                    ->rows(3),
                                TextInput::make('google_site_verification')
                                    ->label('Google Site Verification Token'),
                            ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions()),
            ]);
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $setting = Setting::instance();
        $setting->update($data);

        Notification::make()
            ->title('Settings saved successfully.')
            ->success()
            ->send();
    }
}
