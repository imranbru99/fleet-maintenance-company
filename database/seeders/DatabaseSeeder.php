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
                'phone' => '(614) 555-0525',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fleetspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0525',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@fleetspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0525',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fleetspan Maintenance',
            'company_phone' => '(614) 555-0525',
            'company_email' => 'hello@fleetspan.example',
            'whatsapp' => '16145550525',
            'service_area' => 'Columbus, Dublin, Grove City, Westerville & Central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PM A Service', 'sku' => 'FL-PMA', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'DOT Inspection', 'sku' => 'FL-DOT', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Mobile Service Hour', 'sku' => 'FL-MOB', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Tire Rotation Pair', 'sku' => 'FL-TIRE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 89, 'stock_qty' => 999],
            ['name' => 'Oil Filter Case', 'sku' => 'SUP-OIL', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Air Filter Pack', 'sku' => 'SUP-AIR', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Battery Jump Pack (day)', 'sku' => 'EQ-JMP', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 40, 'stock_qty' => 10],
            ['name' => 'Downtime Report Package', 'sku' => 'FL-RPT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marcus Cole', 'email' => 'marcus@example.com', 'phone' => '(614) 555-6501', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43222', 'address' => '1100 W Broad St'],
            ['name' => 'Lena Ortiz', 'email' => 'lena@cbusfreight.example', 'phone' => '(614) 555-6510', 'company' => 'CBUS Freight', 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '200 Stringtown Rd'],
            ['name' => 'Derek Shaw', 'email' => 'ops@dublinutility.org', 'phone' => '(614) 555-6599', 'company' => 'Dublin Utility Fleet', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5800 Shier Rings'],
            ['name' => 'Aisha Benton', 'email' => 'aisha.benton@example.com', 'phone' => '(614) 555-6588', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '100 S State St'],
            ['name' => 'Owen Park', 'email' => 'owen@midohiotrucks.example', 'phone' => '(614) 555-6577', 'company' => 'Mid-Ohio Trucks', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '50 W Broad St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'PM A — Cole cargo van', 'service_type' => 'pm', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 275],
            ['customer' => 1, 'title' => 'DOT inspect — CBUS Freight box', 'service_type' => 'dot', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 165],
            ['customer' => 2, 'title' => 'Mobile battery — Dublin Utility', 'service_type' => 'mobile', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 145],
            ['customer' => 3, 'title' => 'Tire program — Benton sprinter', 'service_type' => 'tires', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 89, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Downtime board — Mid-Ohio Trucks', 'service_type' => 'report', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 120, 'final_amount' => 120],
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
                    'notes' => 'Seeded demo job for Fleetspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'PM intake — Marcus Cole'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'DOT bay — CBUS Freight'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspect',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'PM Intervals That Match Real Miles',
                'excerpt' => 'Calendars lie when utilization spikes.',
                'cover' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fleetspan sets PM against telematics and route load so Columbus fleets are not guessing.",
            ],
            [
                'title' => 'DOT Defects Belong on the Unit File',
                'excerpt' => 'Audits hate missing paperwork.',
                'cover' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inspection outcomes attach to each unit so managers are not hunting PDFs.",
            ],
            [
                'title' => 'Mobile Service Without Invisible Parts',
                'excerpt' => 'Every road call needs a ticket.',
                'cover' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mobile jobs list parts used and site notes on the same record as shop work.",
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
            ['category' => 'issues', 'title' => 'Unit down with no ETA', 'body' => "1. Open the downtime board.
2. Confirm parts ETA.
3. Assign bay or mobile.
4. Notify dispatch with a new window."],
            ['category' => 'issues', 'title' => 'DOT fail on lights', 'body' => "Replace lamps, retest, document defect clearance on the unit file."],
            ['category' => 'guides', 'title' => 'Onboarding a new fleet to Fleetspan', 'body' => "1. Import unit list.
2. Set PM intervals.
3. Stage filter kits.
4. Schedule first DOT wave.
5. Turn on weekly reports."],
            ['category' => 'guides', 'title' => 'From PM due to back on route', 'body' => "Due alert.
Parts stage.
Bay.
Inspect.
Clear defects.
Invoice.
Update board."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add fleet customers.
2. Create unit jobs.
3. Schedule PM and DOT.
4. Track filters and tires.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: fleet jobs, inventory, invoices, scheduling.
Staff: unit status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Filter kits show zero before PM week', 'body' => "Pull open PM jobs, receive vendor PO, and restage kits by unit type."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
