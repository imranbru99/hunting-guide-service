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
                'phone' => '(406) 555-0174',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgecalloutfitters.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(406) 555-0174',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'guides@ridgecalloutfitters.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(406) 555-0174',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgecall Outfitters',
            'company_phone' => '(406) 555-0174',
            'company_email' => 'hello@ridgecalloutfitters.example',
            'whatsapp' => '14065550174',
            'service_area' => 'Missoula, Bitterroot, Blackfoot & western Montana units',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Elk Hunt Deposit Day', 'sku' => 'HNT-ELK-DEP', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Guide Day Rate', 'sku' => 'HNT-GUIDE-DAY', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Pack-Out Support Day', 'sku' => 'HNT-PACK', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Wall Tent Kit (trip)', 'sku' => 'EQ-TENT', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 14],
            ['name' => 'Optics Loaner Pair', 'sku' => 'EQ-OPT', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 20],
            ['name' => 'Field Meal Pack', 'sku' => 'SUP-MEAL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 80],
            ['name' => 'Radio Kit (day)', 'sku' => 'EQ-RAD', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 25],
            ['name' => 'Lodge Night Bundle', 'sku' => 'LDG-NIGHT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 210, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marcus Hale', 'email' => 'marcus@example.com', 'phone' => '(406) 555-3301', 'company' => null, 'city' => 'Missoula', 'state' => 'MT', 'zip' => '59801', 'address' => '210 Higgins Ave'],
            ['name' => 'Lena Ortiz', 'email' => 'lena@bitterrootbuilds.com', 'phone' => '(406) 555-3310', 'company' => 'Bitterroot Builds', 'city' => 'Hamilton', 'state' => 'MT', 'zip' => '59840', 'address' => '300 Main St'],
            ['name' => 'Jonah Pike', 'email' => 'ops@blackfootcamps.com', 'phone' => '(406) 555-3399', 'company' => 'Blackfoot Camps', 'city' => 'Seeley Lake', 'state' => 'MT', 'zip' => '59868', 'address' => '12 Boy Scout Rd'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone' => '(406) 555-3188', 'company' => null, 'city' => 'Kalispell', 'state' => 'MT', 'zip' => '59901', 'address' => '140 Main St'],
            ['name' => 'Eli Navarro', 'email' => 'eli@oakridgeoutdoors.org', 'phone' => '(406) 555-3177', 'company' => 'Oakridge Outdoors', 'city' => 'Bozeman', 'state' => 'MT', 'zip' => '59715', 'address' => '220 E Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Elk hunt — September Bitterroot', 'service_type' => 'elk', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 6800],
            ['customer' => 1, 'title' => 'Mule deer — glass-and-stalk week', 'service_type' => 'mule_deer', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 7200],
            ['customer' => 2, 'title' => 'Upland bird day — guests', 'service_type' => 'upland', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Drop camp — Blackfoot unit', 'service_type' => 'drop_camp', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 4100, 'final_amount' => 4050],
            ['customer' => 4, 'title' => 'Scout package — pre-season', 'service_type' => 'scout', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 980, 'final_amount' => 960],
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
                    'notes' => 'Seeded demo job for Ridgecall ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Hunt consult — Hale elk'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Gear issue — mule deer party'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'gear',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Match Hunters to Montana Units',
                'excerpt' => 'Fitness, access, and season timing beat wishful thinking.',
                'cover' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgecall starts with honest hike profiles and access notes so opening week is not a surprise fitness test.",
            ],
            [
                'title' => 'Pack-Out Plans That Survive Weather',
                'excerpt' => 'Extraction routes deserve as much attention as the stalk.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log pack-out options on the trip record before animals are down so weather fronts do not strand meat.",
            ],
            [
                'title' => 'What Belongs on a Guided Hunt Gear List',
                'excerpt' => 'Optics, layers, and communications — not novelty gadgets.',
                'cover' => 'https://images.unsplash.com/photo-1510798831973-493206d7f864?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgecall issues kit checklists tied to the job so loaner gear and personal packs do not collide.",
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
            ['category' => 'issues', 'title' => 'Hunt delayed by road washout', 'body' => "1. Confirm alternate access with the guide.
2. Update the trip schedule in ERP.
3. Adjust lodge nights if needed.
4. Reconfirm radio check times."],
            ['category' => 'issues', 'title' => 'Client arrives without proper layers', 'body' => "Issue loaner layers from inventory, note sizes on the trip record, and bill consumables if not returned."],
            ['category' => 'guides', 'title' => 'Client prep checklist before arrival', 'body' => "1. Confirm licenses and tags.
2. Share fitness notes honestly.
3. Review gear list.
4. Arrive with weather layers ready."],
            ['category' => 'guides', 'title' => 'From deposit to opening day', 'body' => "Consult.
Deposit invoice.
Gear kit assigned.
Scout notes shared.
Field days scheduled."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a trip/hunt job.
3. Schedule consults and field days.
4. Track gear kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Gear kit shows zero but tents are in storage', 'body' => "Return kits on completed trips. Adjust stock after physical count. Check open jobs still holding equipment."],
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
