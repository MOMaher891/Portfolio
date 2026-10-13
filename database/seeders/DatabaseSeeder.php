<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with architectural portfolio data.
     */
    public function run(): void
    {
        // 0. Seed Default Admin User
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@portfolio.com'],
            [
                'name' => 'Arch. Layla Al-Mansour',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // 1. Create Sample Company Profile PDF in Storage
        $pdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Resources<<>>/Contents 4 0 R>>endobj\n4 0 obj<</Length 92>>stream\nBT /F1 18 Tf 50 720 Td (ARCH. LAYLA AL-MANSOUR - ARCHITECTURAL PORTFOLIO & PROFILE) Tj ET\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000213 00000 n \ntrailer<</Size 5/Root 1 0 R>>\nstartxref\n355\n%%EOF";
        Storage::disk('public')->put('documents/Architectural_Portfolio_Profile.pdf', $pdfContent);

        // 2. Seed Site Settings
        $settings = [
            'architect_name' => 'ARCH. LAYLA AL-MANSOUR',
            'architect_title' => 'Architectural Engineering & Interior Design',
            'hero_title' => 'Calm, Contemporary Spaces Shaped by Precision & Organic Warmth.',
            'bio_short' => 'Calm, contemporary spaces shaped by precision, architectural rigor, and organic warmth.',
            'bio_long' => 'With over twelve years of architectural engineering practice across Cairo, Dubai, and the Mediterranean, our studio synthesizes pure structural geometry with tactile, warm minimalist materiality. We manage projects from structural and MEP coordination to bespoke millwork and turnkey white-glove handover.',
            'specialty_tags' => 'Interior Architecture, Turnkey Execution, Japandi & Warm Minimalism, Luxury Residential',
            'email' => 'studio@almansour-architecture.com',
            'phone' => '+20 (10) 2345-6789',
            'whatsapp' => '+201023456789',
            'studio_address' => 'Design District, Studio Suite 402, New Cairo, Egypt',
            'instagram' => 'https://instagram.com/almansour.architecture',
            'behance' => 'https://behance.net/almansour-studio',
            'linkedin' => 'https://linkedin.com/in/layla-almansour',
            'years_experience' => '12+',
            'projects_completed' => '85+',
            'awards_count' => '14',
            'portfolio_pdf_path' => 'documents/Architectural_Portfolio_Profile.pdf',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::set($key, $val, 'general');
        }

        // 3. Seed Categories
        $catResidential = Category::updateOrCreate(
            ['slug' => 'residential'],
            [
                'name' => 'Residential Architecture',
                'type' => 'Residential',
                'description' => 'Bespoke private villas, duplexes, and penthouse sanctuaries.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $catCommercial = Category::updateOrCreate(
            ['slug' => 'commercial'],
            [
                'name' => 'Commercial & Flagships',
                'type' => 'Commercial',
                'description' => 'Minimalist corporate headquarters, boutique showrooms, and executive clinics.',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $catHospitality = Category::updateOrCreate(
            ['slug' => 'hospitality'],
            [
                'name' => 'Boutique Hospitality',
                'type' => 'Commercial',
                'description' => 'Luxury boutique hotels, dining lounges, and coastal pavilions.',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        $catTurnkey = Category::updateOrCreate(
            ['slug' => 'turnkey-execution'],
            [
                'name' => 'Turnkey Fit-Outs',
                'type' => 'Service',
                'description' => 'Complete end-to-end engineering supervision, procurement, and execution.',
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 4. Seed Projects
        $projectsData = [
            [
                'category_id' => $catResidential->id,
                'title' => 'Horizon Japandi Residence',
                'slug' => 'horizon-japandi-residence',
                'subtitle' => 'A serene union of Nordic functionalism and Japanese spatial mindfulness in New Cairo.',
                'description' => 'The Horizon Residence was designed for a family seeking quietude away from the urban rhythm. Spanning 580 m², the layout dissolves partitions in favor of rhythmic white oak slats, hand-plastered lime wash walls, and expansive pivot glass openings that invite diffuse northern light into the double-height atrium.',
                'concept' => 'Embracing wabi-sabi through raw fluted travertine, unlacquered bronze fittings, and seamless micro-cement flooring that unifies indoor living with the exterior water feature.',
                'location' => 'Palm Hills, New Cairo',
                'area_sqm' => 580,
                'architectural_style' => 'Japandi Warm Minimalist',
                'service_type' => 'Full Turnkey Interior Architecture',
                'year' => 2025,
                'client_name' => 'Private Residence',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'cover_image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => '/images/before_shell.jpg',
                        'type' => 'before',
                        'caption' => 'Initial Site Inspection: Concrete columns, rough core-shell MEP conduits prior to floor leveling.',
                        'sort_order' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'after',
                        'caption' => 'Turnkey Handover: Custom oak joinery, concealed climate diffusers, and warm textured micro-topping.',
                        'sort_order' => 2,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Double-Height Atrium Lounge with sculptural fluted limestone fireplace.',
                        'sort_order' => 3,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Minimalist monolithic kitchen featuring brushed quartzite island and concealed pantry.',
                        'sort_order' => 4,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Primary Bedroom Suite overlooking Japanese courtyard garden.',
                        'sort_order' => 5,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'floor_plan',
                        'caption' => 'Ground Floor Architectural Circulation & Zoning Plan (Scale 1:100).',
                        'sort_order' => 6,
                    ],
                ],
            ],
            [
                'category_id' => $catResidential->id,
                'title' => 'Alabaster Coastal Penthouse',
                'slug' => 'alabaster-coastal-penthouse',
                'subtitle' => 'Sculptural Mediterranean minimalism overlooking the crystal waters of Marassi.',
                'description' => 'A 340 m² beachfront penthouse re-engineered with curved architectural drywall, custom cast terrazzo floors, and integrated concealed acoustic ceilings. The space balances breeze, glare reduction, and refined tactile luxury.',
                'concept' => 'Monochromatic alabaster tones paired with bleached walnut and soft sheer linen draping to harness shifting coastal sunlight.',
                'location' => 'Marassi Marina, North Coast',
                'area_sqm' => 340,
                'architectural_style' => 'Warm Minimalist',
                'service_type' => 'Turnkey Interior Architecture',
                'year' => 2024,
                'client_name' => 'El-Khaled Family',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'cover_image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18f156d?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'before',
                        'caption' => 'Raw Construction State: Bare concrete slab and exposed exterior masonry.',
                        'sort_order' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'after',
                        'caption' => 'Completed Oceanfront Living Pavilion with continuous frameless glazing.',
                        'sort_order' => 2,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Open-plan dining area with bespoke custom travertine table.',
                        'sort_order' => 3,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'floor_plan',
                        'caption' => 'Penthouse Level Layout & Terrace Integration Plan.',
                        'sort_order' => 4,
                    ],
                ],
            ],
            [
                'category_id' => $catResidential->id,
                'title' => 'Solitude Neo-Classic Duplex',
                'slug' => 'solitude-neo-classic-duplex',
                'subtitle' => 'Restrained classical proportions refined through contemporary architectural rigor.',
                'description' => 'Redefining the classical duplex: high ceilings accentuated with understated geometric moldings, smoked oak herringbone parquetry, and custom brass millwork.',
                'concept' => 'Subtle symmetry meets modern functionality, eliminating visual clutter in favor of timeless editorial presence.',
                'location' => 'Beverly Hills, Sheikh Zayed',
                'area_sqm' => 620,
                'architectural_style' => 'Modern Neo-Classic',
                'service_type' => 'Turnkey Execution',
                'year' => 2025,
                'client_name' => 'Diplomatic Residence',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 3,
                'cover_image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Grand reception salon with custom brass inlays and smoked oak parquet.',
                        'sort_order' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Master bathroom clad in bookmatched Calacatta Viola marble.',
                        'sort_order' => 2,
                    ],
                ],
            ],
            [
                'category_id' => $catCommercial->id,
                'title' => 'Aethelstone Corporate HQ',
                'slug' => 'aethelstone-corporate-hq',
                'subtitle' => 'A calm, acoustically insulated executive headquarters in the Financial District.',
                'description' => '850 m² across two executive floors. Designed to provide serene focus with integrated acoustic oak micro-perforations, hidden ambient lighting, and bespoke executive board suites.',
                'concept' => 'Corporate calm: transitioning away from sterile commercial glass toward warm stone surfaces and residential-grade tactile finishes.',
                'location' => 'Financial District, New Capital',
                'area_sqm' => 850,
                'architectural_style' => 'Monolithic Warm Minimalist',
                'service_type' => 'Commercial Interior Fit-Out',
                'year' => 2024,
                'client_name' => 'Aethelstone Capital',
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => 4,
                'cover_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Executive boardroom with seamless recessed 4K presentation surfaces.',
                        'sort_order' => 1,
                    ],
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Reception lobby with monolithic honed granite check-in desk.',
                        'sort_order' => 2,
                    ],
                ],
            ],
            [
                'category_id' => $catCommercial->id,
                'title' => 'Kanso Aesthetic Dermatology Clinic',
                'slug' => 'kanso-aesthetic-dermatology-clinic',
                'subtitle' => 'A restorative, clinic environment prioritizing client wellness through biophilic design.',
                'description' => '290 m² specialized wellness & dermatology clinic. Features curves, seamless hygienic terrazzo, custom curved acoustic oak cabinetry, and circadian lighting fixtures.',
                'concept' => 'Medical rigor softened by organic Japandi warmth to eliminate client anxiety.',
                'location' => 'Fifth Settlement, Cairo',
                'area_sqm' => 290,
                'architectural_style' => 'Warm Organic Japandi',
                'service_type' => 'Turnkey Healthcare Interior',
                'year' => 2025,
                'client_name' => 'Dr. Nourhan El-Sayed',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 5,
                'cover_image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Waiting sanctuary with curved banquette seating and warm diffused lighting.',
                        'sort_order' => 1,
                    ],
                ],
            ],
            [
                'category_id' => $catHospitality->id,
                'title' => 'The Olive Grove Private Pavilion',
                'slug' => 'the-olive-grove-private-pavilion',
                'subtitle' => 'An indoor-outdoor dining pavilion honoring indigenous limestone and centuries-old olive trees.',
                'description' => '420 m² estate pavilion featuring retractable glass louvered pergolas, rammed earth feature walls, and bespoke low-slung seating.',
                'concept' => 'Seamless architectural continuum between natural landscape and sheltered dining.',
                'location' => 'Marassi Bay',
                'area_sqm' => 420,
                'architectural_style' => 'Warm Minimalist Pavilion',
                'service_type' => 'Architecture & Interior Design',
                'year' => 2024,
                'client_name' => 'Private Estate',
                'is_published' => true,
                'is_featured' => true,
                'sort_order' => 6,
                'cover_image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80',
                'images' => [
                    [
                        'image_path' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80',
                        'type' => 'gallery',
                        'caption' => 'Alfresco terrace pavilion transitioning to reflection pool.',
                        'sort_order' => 1,
                    ],
                ],
            ],
        ];

        foreach ($projectsData as $pData) {
            $images = $pData['images'] ?? [];
            unset($pData['images']);

            $project = Project::updateOrCreate(
                ['slug' => $pData['slug']],
                $pData
            );

            // Re-sync images
            $project->images()->delete();
            foreach ($images as $img) {
                $project->images()->create([
                    'image_path' => $img['image_path'],
                    'thumbnail_path' => $img['image_path'], // Fallback to high-res CDN url for seed
                    'type' => $img['type'],
                    'caption' => $img['caption'],
                    'sort_order' => $img['sort_order'],
                ]);
            }
        }

        // 5. Seed Consultation Inquiries
        $inquiriesData = [
            [
                'name' => 'Eng. Karim Soliman',
                'phone' => '+201012345678',
                'email' => 'karim.soliman@techcorp.eg',
                'space_type' => 'Private Villa',
                'approx_area' => '520 m²',
                'budget_range' => '$80,000 - $120,000',
                'message' => 'Looking for complete turnkey interior architecture for our standalone villa in Palm Hills October. We love the Japandi minimal aesthetic with light oak and travertine.',
                'status' => 'new',
                'internal_notes' => 'High priority inquiry. Needs site inspection next Tuesday.',
            ],
            [
                'name' => 'Dr. Mona Radwan',
                'phone' => '+201098765432',
                'email' => 'mona.radwan@aestheticcairo.com',
                'space_type' => 'Boutique Office / Clinic',
                'approx_area' => '320 m²',
                'budget_range' => '$50,000 - $75,000',
                'message' => 'Inquiring about turnkey execution for a specialized medical spa in New Cairo. Need soundproofing and hygienic warm minimalist finishes.',
                'status' => 'contacted',
                'internal_notes' => 'Sent introductory portfolio brochure. Meeting scheduled for Thursday.',
            ],
            [
                'name' => 'Tarek Mansour',
                'phone' => '+201122334455',
                'email' => 'tmansour@marassilux.com',
                'space_type' => 'Penthouse / Duplex',
                'approx_area' => '400 m²',
                'budget_range' => '$100,000+',
                'message' => 'Renovation of a coastal duplex in Marassi. Require Before & After structural redesign and terrace pool integration.',
                'status' => 'closed',
                'internal_notes' => 'Contract signed. Project transitioned to execution stage.',
            ],
        ];

        foreach ($inquiriesData as $inq) {
            Inquiry::create($inq);
        }
    }
}
