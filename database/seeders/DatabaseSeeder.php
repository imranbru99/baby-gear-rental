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
                'phone' => '(303) 555-0167',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nestloanbaby.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0167',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'delivery@nestloanbaby.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0167',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nestloan Baby Gear',
            'company_phone' => '(303) 555-0167',
            'company_email' => 'hello@nestloanbaby.example',
            'whatsapp' => '13035550167',
            'service_area' => 'Denver, Boulder, Aurora, Centennial & Front Range hotels',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Travel Stroller (day)', 'sku' => 'BG-STR-DAY', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Pack-n-Play (day)', 'sku' => 'BG-CRB-DAY', 'category' => 'equipment', 'unit_cost' => 7, 'unit_price' => 24, 'stock_qty' => 45],
            ['name' => 'High Chair (day)', 'sku' => 'BG-HC-DAY', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 16, 'stock_qty' => 40],
            ['name' => 'Pump Kit (day)', 'sku' => 'BG-PMP-DAY', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 32, 'stock_qty' => 25],
            ['name' => 'Hotel Delivery Fee', 'sku' => 'BG-DEL-HTL', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Sanitation Cycle', 'sku' => 'BG-SAN', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Week Bundle Deposit', 'sku' => 'BG-BND-DEP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Late Return Fee', 'sku' => 'BG-LATE', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 35, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '900 E 9th Ave'],
            ['name' => 'Jordan Ellis', 'email' => 'jordan@milehighhotels.com', 'phone' => '(303) 555-3310', 'company' => 'Mile High Hotels', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 17th St'],
            ['name' => 'Priya Nair', 'email' => 'ops@boulderfamily.com', 'phone' => '(303) 555-3399', 'company' => 'Boulder Family Collective', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1400 S Havana'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@centennialparents.org', 'phone' => '(303) 555-3177', 'company' => 'Centennial Parents Network', 'city' => 'Centennial', 'state' => 'CO', 'zip' => '80112', 'address' => '7009 S Potomac'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Stroller + crib — airport hotel week', 'service_type' => 'hotel', 'status' => 'scheduled', 'sq_ft' => 7, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Week bundle — visiting grandparents', 'service_type' => 'bundle', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Pump kit — short stay', 'service_type' => 'pump', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'High chair kit — downtown condo', 'service_type' => 'highchair', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 64, 'final_amount' => 64],
            ['customer' => 4, 'title' => 'Travel stroller — Boulder weekend', 'service_type' => 'stroller', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 84, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo job for Nestloan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Hotel lobby drop — Mile High'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — week bundle return'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Sanitation Logs Should Show Parents',
                'excerpt' => 'Clean gear is a process — not a promise on a sticker.',
                'cover' => 'https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nestloan records wash cycles against each SKU so the next family sees readiness, not guesswork.",
            ],
            [
                'title' => 'Hotel Delivery Windows That Survive Check-In Chaos',
                'excerpt' => 'Lobby drops need room notes and backup contacts.',
                'cover' => 'https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We sync concierge contacts on the rental job so gear is not stranded at the front desk.",
            ],
            [
                'title' => 'Bundles Beat Piecemeal Rentals for Week Trips',
                'excerpt' => 'Stroller + sleep + meal seats reduce mid-week panic buys.',
                'cover' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1200&q=80',
                'body' => "Week bundles price deposits and late fees up front so invoices match expectations.",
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
            ['category' => 'issues', 'title' => 'Stroller delayed past hotel check-in', 'body' => "1. Notify guest and concierge.
2. Offer lobby hold instructions.
3. Update delivery window in ERP.
4. Log delay reason on the job."],
            ['category' => 'issues', 'title' => 'Return missing pump parts', 'body' => "Pause deposit refund, list missing SKUs, invoice replacements, and quarantine the kit."],
            ['category' => 'guides', 'title' => 'Guest prep checklist before delivery', 'body' => "1. Confirm address and room.
2. Share elevator or lobby notes.
3. Review bundle contents.
4. Keep phone on for delivery window."],
            ['category' => 'guides', 'title' => 'From reserve to sanitized return', 'body' => "Reserve.
Deposit.
Sanitize.
Deliver.
Pickup.
Clean cycle.
Close invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a rental job.
3. Schedule delivery/pickup.
4. Track gear inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: delivery and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'SKU shows available but warehouse empty', 'body' => "Return units from closed jobs. Adjust stock after count. Check open rentals holding gear."],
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
