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
                'phone' => '(512) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@neonbayarcade.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'hosts@neonbayarcade.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Neonbay Arcade',
            'company_phone' => '(512) 555-0614',
            'company_email' => 'hello@neonbayarcade.example',
            'whatsapp' => '15125550614',
            'service_area' => 'Austin, South Congress, Round Rock & South Metro',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Play Card $20 Load', 'sku' => 'AR-C20', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 20, 'stock_qty' => 999],
            ['name' => 'Play Card $50 Load', 'sku' => 'AR-C50', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 50, 'stock_qty' => 999],
            ['name' => 'Party Room 2hr', 'sku' => 'AR-PARTY', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 249, 'stock_qty' => 999],
            ['name' => 'VR Bay 30min', 'sku' => 'AR-VR30', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Group Event Package', 'sku' => 'AR-GRP', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 599, 'stock_qty' => 999],
            ['name' => 'Prize Ticket Bundle', 'sku' => 'SUP-TIX', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 500],
            ['name' => 'Headset Wipe Pack', 'sku' => 'SUP-WIPE', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Cabinet Tech Hour', 'sku' => 'AR-TECH', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(512) 555-7401', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '5500 S Congress Ave'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@socoevents.example', 'phone' => '(512) 555-7410', 'company' => 'SoCo Events', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Lamar'],
            ['name' => 'Priya Shah', 'email' => 'ops@roundrockstem.org', 'phone' => '(512) 555-7499', 'company' => 'Round Rock STEM Club', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris.nguyen@example.com', 'phone' => '(512) 555-7488', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78741', 'address' => '2000 E Riverside'],
            ['name' => 'Lila Torres', 'email' => 'lila@neonparties.example', 'phone' => '(512) 555-7477', 'company' => 'Neon Parties ATX', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78748', 'address' => '9100 S I-35'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Card loads — Chen birthday prep', 'service_type' => 'card', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 160],
            ['customer' => 1, 'title' => 'Party room — SoCo Events', 'service_type' => 'party', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 249],
            ['customer' => 2, 'title' => 'VR bay block — Round Rock STEM', 'service_type' => 'vr', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 280],
            ['customer' => 3, 'title' => 'Group event — Nguyen office', 'service_type' => 'group', 'status' => 'completed', 'sq_ft' => 25, 'quoted_amount' => 599, 'final_amount' => 580],
            ['customer' => 4, 'title' => 'Cabinet tech + prize restock — Neon Parties', 'service_type' => 'tech', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 340, 'final_amount' => 340],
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
                    'notes' => 'Seeded demo job for Neonbay ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Party host — SoCo Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'party',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'VR bay — Round Rock STEM'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'vr',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Party Timers Beat Guesswork on Saturdays',
                'excerpt' => 'Late starts cascade.',
                'cover' => 'https://images.unsplash.com/photo-1511882150382-421056c89033?auto=format&fit=crop&w=1200&q=80',
                'body' => "Neonbay locks room clocks so Austin hosts and kitchens share one start time.",
            ],
            [
                'title' => 'Cabinet Downtime Belongs on the Floor Map',
                'excerpt' => 'Outages hide in noise.',
                'cover' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tech tickets pin location and ETA next to play revenue.",
            ],
            [
                'title' => 'Prize Counters Run on Reorder Points',
                'excerpt' => 'Empty shelves kill redemption joy.',
                'cover' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track ticket SKUs so weekend favorites restock before Friday.",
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
            ['category' => 'issues', 'title' => 'Cabinet offline during party', 'body' => "1. Open tech ticket on the map.
2. Redirect guests to nearby games.
3. Comp card value if needed.
4. Log downtime for the weekly board."],
            ['category' => 'issues', 'title' => 'VR headset fogging mid-session', 'body' => "Pause bay, wipe lenses, extend session by five minutes, and note hygiene pack use."],
            ['category' => 'guides', 'title' => 'Prep checklist for a Neonbay party', 'body' => "1. Confirm headcount.
2. Preload cards.
3. Arrive 15 minutes early.
4. Name a host contact."],
            ['category' => 'guides', 'title' => 'From inquiry to group event invoice', 'body' => "Hold room.
Deposit.
Card loads.
Host script.
Play.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create events/play jobs.
3. Schedule party rooms.
4. Track prizes and wipes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: events, inventory, invoices, scheduling.
Staff: floor notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Card balances not matching desk report', 'body' => "Reconcile loads vs play in Projects, void duplicate loads, and reissue cards."],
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
