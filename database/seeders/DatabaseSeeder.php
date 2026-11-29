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
                'phone' => '(206) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearnestsystems.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'sessions@clearnestsystems.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearnest Systems',
            'company_phone' => '(206) 555-0194',
            'company_email' => 'hello@clearnestsystems.example',
            'whatsapp' => '12065550194',
            'service_area' => 'Seattle, Bellevue, Kirkland, Redmond & Eastside',
            'tax_rate' => '10.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Declutter Session (3 hr)', 'sku' => 'CLR-SES-3', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 120],
            ['name' => 'Whole-Home Package', 'sku' => 'CLR-HOME', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2400, 'stock_qty' => 40],
            ['name' => 'Closet System Install Day', 'sku' => 'CLR-CLO', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 850, 'stock_qty' => 70],
            ['name' => 'Pantry Reset Kit', 'sku' => 'CLR-PAN', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 140, 'stock_qty' => 100],
            ['name' => 'Label & Bin Starter Pack', 'sku' => 'CLR-BIN', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 180],
            ['name' => 'Home Office Systems Day', 'sku' => 'CLR-OFF', 'category' => 'service', 'unit_cost' => 260, 'unit_price' => 680, 'stock_qty' => 60],
            ['name' => 'Garage Sort-Down Day', 'sku' => 'CLR-GAR', 'category' => 'service', 'unit_cost' => 340, 'unit_price' => 890, 'stock_qty' => 50],
            ['name' => 'Donation Pickup Coordination', 'sku' => 'CLR-DON', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 150, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Park', 'email' => 'hannah@eastsidehomes.example', 'phone' => '(206) 555-7701', 'company' => 'Eastside Homes Group', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '10500 NE 8th St'],
            ['name' => 'Omar Said', 'email' => 'omar@kirklandfamilies.example', 'phone' => '(425) 555-7710', 'company' => 'Kirkland Families Co-op', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '123 5th Ave'],
            ['name' => 'Julia West', 'email' => 'julia@redmondtech.example', 'phone' => '(425) 555-7799', 'company' => 'Redmond Tech Households', 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '16071 Cleveland St'],
            ['name' => 'Ben Alvarez', 'email' => 'ben.alvarez@example.com', 'phone' => '(206) 555-7788', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '400 N 36th St'],
            ['name' => 'Grace Kim', 'email' => 'grace@queenannecondos.example', 'phone' => '(206) 555-7777', 'company' => 'Queen Anne Condos', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '200 W Mercer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Whole-home — Eastside Homes Bellevue', 'service_type' => 'wholehome', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Closets — Kirkland Families', 'service_type' => 'closet', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 850],
            ['customer' => 2, 'title' => 'Pantry + kitchen — Redmond Tech', 'service_type' => 'kitchen', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Office systems — Alvarez', 'service_type' => 'office', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 680, 'final_amount' => 660],
            ['customer' => 4, 'title' => 'Donation logistics — Queen Anne Condos', 'service_type' => 'donation', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 450, 'final_amount' => 450],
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
                    'notes' => 'Seeded demo job for Clearnest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2) : 0,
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
            ['title' => 'Consult — Eastside Homes Bellevue'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Closet session — Kirkland Families'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Declutter Sessions That Do Not Wander',
                'excerpt' => 'Zones need a map.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearnest sequences rooms so keep/donate decisions stay paced.",
            ],
            [
                'title' => 'Closets That Survive a Busy Week',
                'excerpt' => 'Labels beat vibes.',
                'cover' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We leave category maps and kit SKUs so hanging space stays honest.",
            ],
            [
                'title' => 'Donation Logistics Without Garage Piles',
                'excerpt' => 'Bags need a pickup.',
                'cover' => 'https://images.unsplash.com/photo-1615876235089-da98cd959c29?auto=format&fit=crop&w=1200&q=80',
                'body' => "Donation jobs schedule haulers and attach receipts to the household file.",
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
            ['category' => 'issues', 'title' => 'Client overwhelmed mid-session', 'body' => "1. Pause zone.
2. Shrink decision set.
3. Schedule follow-up.
4. Note emotional load on job."],
            ['category' => 'issues', 'title' => 'Donation bags left too long', 'body' => "Escalate pickup SKU, confirm hauler ETA, photograph staging area, update client."],
            ['category' => 'guides', 'title' => 'Preparing for a Clearnest session', 'body' => "1. Clear a landing table.
2. List must-keep categories.
3. Note stairs/parking.
4. Decide donation preferences."],
            ['category' => 'guides', 'title' => 'From consult to maintenance visit', 'body' => "Consult.
Zone map.
Session.
Kits.
Donate.
Photo.
Follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add household clients.
2. Create a session job.
3. Schedule visits.
4. Track bin/kit SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sessions, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Bin kit inventory shows zero', 'body' => "Return unused kits. Adjust after count. Check open sessions holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
