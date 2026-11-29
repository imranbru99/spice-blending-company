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
                'phone' => '(504) 555-0200',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@piperforge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(504) 555-0200',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'mill@piperforge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(504) 555-0200',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Piperforge Spices',
            'company_phone' => '(504) 555-0200',
            'company_email' => 'hello@piperforge.example',
            'whatsapp' => '15045550200',
            'service_area' => 'New Orleans, Metairie, Baton Rouge & Gulf Coast',
            'tax_rate' => '9.45',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Creole Rub (lb)', 'sku' => 'SP-CREOLE-LB', 'category' => 'finished', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 90],
            ['name' => 'Smoked Paprika Blend (lb)', 'sku' => 'SP-PAP-LB', 'category' => 'finished', 'unit_cost' => 9, 'unit_price' => 20, 'stock_qty' => 70],
            ['name' => 'Whole Cumin (lb)', 'sku' => 'RAW-CUMIN', 'category' => 'raw', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Sea Salt Flake (lb)', 'sku' => 'RAW-SALT', 'category' => 'raw', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'Jar 4oz Empty', 'sku' => 'PKG-JAR-4', 'category' => 'packaging', 'unit_cost' => 0.45, 'unit_price' => 0, 'stock_qty' => 1200],
            ['name' => 'Custom Rub Development', 'sku' => 'SVC-RUB', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Grind-to-Order Fee', 'sku' => 'SVC-GRIND', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Tasting Lab Seat', 'sku' => 'SVC-LAB', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 60, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Remy Baptiste', 'email' => 'remy@magazinerestaurant.example', 'phone' => '(504) 555-3301', 'company' => 'Magazine Restaurant Group', 'city' => 'New Orleans', 'state' => 'LA', 'zip' => '70130', 'address' => '800 Magazine St'],
            ['name' => 'Tessa Nguyen', 'email' => 'ops@metairiebutcher.example', 'phone' => '(504) 555-3310', 'company' => 'Metairie Butcher Co', 'city' => 'Metairie', 'state' => 'LA', 'zip' => '70002', 'address' => '3501 Severn Ave'],
            ['name' => 'Omar Hassan', 'email' => 'omar@batonrougekitchen.example', 'phone' => '(225) 555-3399', 'company' => 'Baton Rouge Kitchen Co-op', 'city' => 'Baton Rouge', 'state' => 'LA', 'zip' => '70802', 'address' => '200 Third St'],
            ['name' => 'Lila Cormier', 'email' => 'lila@gulfretail.example', 'phone' => '(504) 555-3188', 'company' => 'Gulf Retail Foods', 'city' => 'New Orleans', 'state' => 'LA', 'zip' => '70115', 'address' => '4100 Magazine St'],
            ['name' => 'Diego Santos', 'email' => 'diego@frenchquarterbbq.example', 'phone' => '(504) 555-3177', 'company' => 'French Quarter BBQ', 'city' => 'New Orleans', 'state' => 'LA', 'zip' => '70116', 'address' => '700 Bourbon St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'House rub — Magazine Restaurant', 'service_type' => 'house', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Wholesale paprika — Metairie', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 1600],
            ['customer' => 2, 'title' => 'Private label — Gulf Retail', 'service_type' => 'private_label', 'status' => 'quoted', 'sq_ft' => 1000, 'quoted_amount' => 12500],
            ['customer' => 3, 'title' => 'Grind-to-order — Baton Rouge', 'service_type' => 'grind', 'status' => 'completed', 'sq_ft' => 25, 'quoted_amount' => 875, 'final_amount' => 850],
            ['customer' => 4, 'title' => 'Tasting lab — French Quarter BBQ', 'service_type' => 'lab', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 480, 'final_amount' => 480],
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
                    'notes' => 'Seeded demo job for Piperforge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.45/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.45/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.45/100), 2) : 0,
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
            ['title' => 'Grind lock — Magazine house rub'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Chef tasting — French Quarter'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'tasting',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Grind Specs Belong on the Lock',
                'excerpt' => 'Mesh is flavor.',
                'cover' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Piperforge never scales a rub until mesh size and toast notes are signed.",
            ],
            [
                'title' => 'Salt Percent Without Surprises',
                'excerpt' => 'Sodium targets matter.',
                'cover' => 'https://images.unsplash.com/photo-1506368249639-73a05d4d88b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We print salt percent on wholesale packs so kitchens can plate consistently.",
            ],
            [
                'title' => 'Celery and Mustard Allergen Flags',
                'excerpt' => 'Label before grind.',
                'cover' => 'https://images.unsplash.com/photo-1532336414038-cf19250c5757?auto=format&fit=crop&w=1200&q=80',
                'body' => "Allergen-adjacent spices are flagged on every private-label job.",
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
            ['category' => 'issues', 'title' => 'Reorder heat differs from lock', 'body' => "1. Compare spice lot IDs.
2. Re-test mesh.
3. Adjust or quarantine.
4. Notify the kitchen."],
            ['category' => 'issues', 'title' => 'Jar label allergen mismatch', 'body' => "Hold packing, reprint panels, and update the private-label job."],
            ['category' => 'guides', 'title' => 'Prep checklist before grind day', 'body' => "1. Pull locked recipe.
2. Verify whole spice lots.
3. Calibrate mill.
4. Reserve jars."],
            ['category' => 'guides', 'title' => 'From tasting lab to wholesale reorder', 'body' => "Lab.
Lock.
Produce.
Invoice.
Reorder."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add kitchen accounts.
2. Create a blend job.
3. Schedule grind and tastings.
4. Track raw spice and jars.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: blend jobs, inventory, invoices, scheduling.
Staff: mill notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Raw spice SKU shows zero', 'body' => "Receive POs, adjust after count, check open grind jobs."],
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
