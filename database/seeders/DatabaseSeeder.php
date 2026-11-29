<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(602) 555-3702',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kinova.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-3702',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'journeys@kinova.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-3702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kinova Surrogacy Circuits',
            'company_phone' => '(602) 555-3702',
            'company_email' => 'hello@kinova.example',
            'whatsapp' => '16025553702',
            'service_area' => 'Phoenix, Valley of the Sun & U.S. surrogacy travel corridors',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'KV-BRIEF', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Match Coordination', 'sku' => 'KV-MATCH', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 880, 'stock_qty' => 999],
            ['name' => 'Clinic Itinerary', 'sku' => 'KV-CLIN', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Legal Packet Routing', 'sku' => 'KV-LEGAL', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Birth-Week Lodging Desk', 'sku' => 'KV-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Document Credit Pack', 'sku' => 'KV-DOC', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 22],
            ['name' => 'Private Coordinator Add-On', 'sku' => 'KV-PRIV', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 390, 'stock_qty' => 999],
            ['name' => 'Journey-Week Support Day', 'sku' => 'KV-SUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 165, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(602) 555-3901', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '40 N Central Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@scottsdaleclinic.example', 'phone' => '(602) 555-3910', 'company' => 'Scottsdale Clinic Collective', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '100 E Indian School'],
            ['name' => 'Maya Quinn', 'email' => 'ops@tempeserve.example', 'phone' => '(602) 555-3999', 'company' => 'Tempe Serve Collective', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '200 E University Dr'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(602) 555-3188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '222 Main St'],
            ['name' => 'Avery Ng', 'email' => 'avery@kinovanet.example', 'phone' => '(602) 555-3177', 'company' => 'Kinova Network', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '300 E Camelback Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Match - Scottsdale Clinic', 'service_type' => 'match', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 880],
            ['customer' => 2, 'title' => 'Clinic - Tempe Serve', 'service_type' => 'clinic', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 310],
            ['customer' => 3, 'title' => 'Legal - Park', 'service_type' => 'legal', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 145, 'final_amount' => 145],
            ['customer' => 4, 'title' => 'Lodging - Kinova Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 225],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Kinova ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Match - Scottsdale Clinic'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Match Windows on Day One',
                'excerpt' => 'A vague match list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kinova keeps travel holds and document counts on one Phoenix board.",
            ],
            [
                'title' => 'Clinic Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a surrogacy travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clinic jobs attach appointment notes before tickets lock.",
            ],
            [
                'title' => 'Legal Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose filing counts.',
                'cover' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Legal jobs publish credits per journey.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Clinic cancelled after travel days locked', 'body' => "Open the clinic desk, hold travel days, then update the journey with alternate clinics."],
            ['category' => 'issues', 'title' => 'Legal packet short mid-journey', 'body' => "Pull the legal board, reissue packet notes, then confirm with counsel desk."],
            ['category' => 'guides', 'title' => 'First surrogacy journey intake checklist', 'body' => "1. List goals and dates.
2. Note match preferences.
3. Share travel windows.
4. Flag legal budget band."],
            ['category' => 'guides', 'title' => 'From intake to birth-week close', 'body' => "Intake.
Match coordination.
Clinic itinerary.
Legal packet.
Birth-week lodging.
Journey-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add intended parents.
2. Create journeys.
3. Schedule intakes.
4. Track document packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: journeys, inventory, invoices, scheduling.
Staff: booking status and family updates."],
            ['category' => 'troubleshoot', 'title' => 'Document inventory shows zero mid-journey', 'body' => "Reconcile issued packs against open journeys, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
