<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (File::exists(public_path('images/products'))) {
            File::ensureDirectoryExists(storage_path('app/public/products'));
            File::copyDirectory(public_path('images/products'), storage_path('app/public/products'));
        }

        // 1. Products (Homepage "Products" cards)
        $products = [
            [
                'number_label' => '01',
                'badge_label' => 'FEATURED',
                'title' => 'Kitchen Cabinets',
                'category' => 'Kitchens',
                'description' => 'Custom kitchen systems and project-ready cabinetry.',
                'details' => 'Bespoke modular and custom kitchen cabinetry engineered with moisture-resistant boards, quartz and sintered stone countertops, soft-close European hardware, and integrated appliance housings.',
                'image' => 'images/products/kitchen-cabinets.jpg',
                'sort_order' => 1,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'number_label' => '02',
                'badge_label' => 'FEATURED',
                'title' => 'Wardrobes & Closets',
                'category' => 'Wardrobes',
                'description' => 'Built-in wardrobe and storage solutions.',
                'details' => 'Tailored walk-in closets, glass-front wardrobes, and modular dressing room joinery featuring integrated LED strip illumination and custom organizer drawers.',
                'image' => 'images/products/wardrobes-closets.jpg',
                'sort_order' => 2,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'number_label' => '03',
                'badge_label' => 'FEATURED',
                'title' => 'Tiles & Surfaces',
                'category' => 'Surfaces',
                'description' => 'Interior surface materials for residential and commercial projects.',
                'details' => 'Large-format porcelain slabs, book-matched marble finishes, timber wall cladding, and architectural flooring sourced directly from leading international factories.',
                'image' => 'images/products/tiles-surfaces.jpg',
                'sort_order' => 3,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'number_label' => '04',
                'title' => 'Sanitary Ware',
                'category' => 'Bathrooms',
                'description' => 'Bathroom fixtures and coordinated sanitary solutions.',
                'details' => 'Minimalist ceramics, concealed cisterns, freestanding tubs, brushed metallic mixers, and coordinated bathroom vanity assemblies.',
                'image' => 'images/products/sanitary-ware.jpg',
                'sort_order' => 4,
                'is_active' => true,
                'featured' => false,
            ],
            [
                'number_label' => '05',
                'title' => 'Aluminium Windows & Doors',
                'category' => 'Architectural',
                'description' => 'Project-ready aluminium systems and openings.',
                'details' => 'Thermal-break aluminium sliding systems, panoramic curtain profiles, and precision acoustic interior doors built for Ethiopian residential and commercial developments.',
                'image' => 'images/products/aluminium-windows-doors.jpg',
                'sort_order' => 5,
                'is_active' => true,
                'featured' => false,
            ],
            [
                'number_label' => '06',
                'title' => 'Lighting',
                'category' => 'Lighting',
                'description' => 'Lighting solutions for complete interior schemes.',
                'details' => 'Architectural recessed track systems, warm ambient linear LEDs, statement chandeliers, and facade lighting coordinated to your interior palette.',
                'image' => 'images/products/lighting.jpg',
                'sort_order' => 6,
                'is_active' => true,
                'featured' => false,
            ],
            [
                'number_label' => '07',
                'title' => 'Furniture & Décor',
                'category' => 'Furniture',
                'description' => 'Furniture and décor packages for finished spaces.',
                'details' => 'Complete loose-furniture packages for villas, apartments, corporate offices, and hospitality suites—from sculpted sofas and dining sets to executive workstations.',
                'image' => 'images/products/furniture-decor.jpg',
                'sort_order' => 7,
                'is_active' => true,
                'featured' => false,
            ],
            [
                'number_label' => '08',
                'title' => 'Material Samples',
                'category' => 'Architectural',
                'description' => 'Sample-led selection and client approval before ordering.',
                'details' => 'Hands-on material boards, wood veneers, stone swatches, and hardware kits reviewed with clients and architects prior to factory production.',
                'image' => 'images/products/material-samples.jpg',
                'sort_order' => 8,
                'is_active' => true,
                'featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['title' => $product['title']],
                $product
            );
        }

        // 2. Services ("Solutions" section)
        $services = [
            [
                'icon' => 'heroicon-o-clipboard-document-check',
                'title' => 'Project Management',
                'description' => 'Client engagement, site measurements, architectural layouts and full coordination.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'icon' => 'heroicon-o-wrench-screwdriver',
                'title' => 'Interior Finishing & Installation',
                'description' => 'Local physical assembly, craftsmanship and turnkey on-site installation across Ethiopia.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'icon' => 'heroicon-o-globe-americas',
                'title' => 'Global Procurement',
                'description' => 'Factory-direct sourcing, container consolidation and international supply chain coordination.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'icon' => 'heroicon-o-building-office-2',
                'title' => 'Architectural & Developer Solutions',
                'description' => 'Tailored interior solutions for luxury private villas, real-estate mock-up apartments, boutique hotels and commercial offices.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service
            );
        }

        // 3. ProcessSteps ("How We Work" section)
        $steps = [
            [
                'step_label' => 'STEP 01',
                'title' => 'Project Brief',
                'description' => 'Architectural layouts, site measurements and design briefs are shared.',
                'image' => 'images/about.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'step_label' => 'STEP 02',
                'title' => 'Design & Quotation',
                'description' => '3D renderings, production drawings, itemized BOQ and pricing.',
                'image' => 'images/products/kitchen-cabinets.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'step_label' => 'STEP 03',
                'title' => 'Samples & Agreement',
                'description' => 'Materials are reviewed and approved before order confirmation.',
                'image' => 'images/products/material-samples.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'step_label' => 'STEP 04',
                'title' => 'Production & QC',
                'description' => 'Manufacturing, photo/video QC, export packing and container loading.',
                'image' => 'images/gallery-2.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'step_label' => 'STEP 05',
                'title' => 'Delivery & Installation',
                'description' => 'Customs clearance, transport and on-site installation in Ethiopia.',
                'image' => 'images/gallery-1.jpg',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($steps as $step) {
            ProcessStep::updateOrCreate(
                ['title' => $step['title']],
                $step
            );
        }

        // 4. GalleryItems (Homepage "Showroom" gallery)
        $galleryItems = [
            [
                'title' => 'Signature Interiors',
                'caption' => '01 · SIGNATURE INTERIORS',
                'description' => 'Warm wood, marble and architectural lighting in open luxury living spaces.',
                'explanation' => 'Bespoke interior finishing designed for high-end residential villas and luxury apartments. Featuring book-matched Italian marble feature walls, architectural timber acoustic paneling, and layered ambient LED lighting tailored for modern Ethiopian living.',
                'image' => 'images/gallery-1.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kitchen Solutions',
                'caption' => '02 · KITCHEN SOLUTIONS',
                'description' => 'Premium custom cabinetry, integrated islands, and coordinated kitchen surfaces.',
                'explanation' => 'Turnkey German and Italian inspired kitchen systems crafted with scratch-resistant quartz waterfall countertops, soft-close hardware, integrated hidden appliances, and custom pantry joinery directly sourced from premier manufacturers.',
                'image' => 'images/gallery-2.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Showroom Experience',
                'caption' => '03 · SHOWROOM EXPERIENCE',
                'description' => 'Material sample displays, architectural profiles, and personalized design consultation.',
                'explanation' => 'Our Addis Ababa design hub and showroom brings physical material samples, sanitary fixtures, thermal-break aluminium window profiles, and luxury tile collections together for hands-on evaluation, 3D render review, and consultation before procurement.',
                'image' => 'images/gallery-3.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($galleryItems as $item) {
            GalleryItem::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        // 5. TeamMembers
        $teamMembers = [
            [
                'name' => 'Abdulhamid Sherefa Negashe',
                'role' => 'Co-Founder & Managing Director',
                'bio' => 'Co-founder leading client engagement, strategic partnerships, and operations across Ethiopian residential and commercial finishing projects.',
                'photo' => null,
                'linkedin_url' => 'https://linkedin.com',
                'email' => 'abdulhamid@adorntrading.com',
                'sort_order' => 1,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'name' => 'Ayub Nuredin Negashe',
                'role' => 'Co-Founder & Head of Procurement',
                'bio' => 'Co-founder managing international supply chains, global manufacturer relations, and end-to-end container logistics.',
                'photo' => null,
                'linkedin_url' => 'https://linkedin.com',
                'email' => 'ayub@adorntrading.com',
                'sort_order' => 2,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'name' => 'Selamawit Tadesse',
                'role' => 'Lead Interior Designer',
                'bio' => 'Specializing in luxury residential interior concepts, custom cabinetry layouts, and coordinated material boards.',
                'photo' => null,
                'linkedin_url' => 'https://linkedin.com',
                'email' => 'selamawit@adorntrading.com',
                'sort_order' => 3,
                'is_active' => true,
                'featured' => true,
            ],
            [
                'name' => 'Dawit Bekele',
                'role' => 'Senior Project Architect',
                'bio' => 'Overseeing technical drawings, site measurements, and precision on-site installation across multi-unit developments.',
                'photo' => null,
                'linkedin_url' => 'https://linkedin.com',
                'email' => 'dawit@adorntrading.com',
                'sort_order' => 4,
                'is_active' => true,
                'featured' => false,
            ],
            [
                'name' => 'Hanna Girma',
                'role' => 'Client Relations & Showroom Manager',
                'bio' => 'Dedicated to sample approvals, personalized client consultations, and post-installation support.',
                'photo' => null,
                'linkedin_url' => 'https://linkedin.com',
                'email' => 'hanna@adorntrading.com',
                'sort_order' => 5,
                'is_active' => true,
                'featured' => false,
            ],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }
    }
}
