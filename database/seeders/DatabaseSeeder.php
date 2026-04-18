<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use App\Models\Employee;
use App\Models\Agent;
use App\Models\Client;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Attendance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Core Users & Roles
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@nexus.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // 2. Departments
        $depts = [
            ['name' => 'Executive Office', 'status' => 'active'],
            ['name' => 'Engineering', 'status' => 'active'],
            ['name' => 'Human Resources', 'status' => 'active'],
            ['name' => 'Sales & Marketing', 'status' => 'active'],
            ['name' => 'Finance', 'status' => 'active'],
            ['name' => 'Customer Support', 'status' => 'active'],
        ];
        foreach ($depts as $d) Department::create($d);

        // 3. Roles
        $roles = [
            ['name' => 'Chief Executive Officer', 'base_salary' => 155000],
            ['name' => 'Senior Software Engineer', 'base_salary' => 95000],
            ['name' => 'Junior Developer', 'base_salary' => 45000],
            ['name' => 'HR Manager', 'base_salary' => 65000],
            ['name' => 'Accountant', 'base_salary' => 55000],
            ['name' => 'Sales Representative', 'base_salary' => 40000],
        ];
        foreach ($roles as $r) Role::create($r);

        // 4. Employees (15 records)
        $firstNames = ['James', 'Mary', 'Robert', 'Patricia', 'John', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson'];
        
        for ($i = 0; $i < 15; $i++) {
            Employee::create([
                'first_name' => $firstNames[$i],
                'last_name' => $lastNames[$i],
                'email' => strtolower($firstNames[$i]) . '.' . strtolower($lastNames[$i]) . '@nexus.com',
                'gender' => ($i % 2 == 0) ? 'male' : 'female',
                'dob' => Carbon::now()->subYears(rand(22, 50))->subDays(rand(1, 365)),
                'joining_date' => Carbon::now()->subMonths(rand(1, 48)),
                'address' => rand(100, 999) . " Enterprise St, Suite " . rand(1, 50) . ", Business District",
                'phone' => '+1 (555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'national_id' => 'NID-' . rand(100000, 999999),
                'bank_account_number' => 'ACC-' . rand(10000000, 99999999),
                'emergency_contact' => 'Emergency Contact ' . ($i + 1) . ' - +1 (555) 000-' . rand(1000, 9999),
                'department_id' => rand(1, 6),
                'role_id' => rand(1, 6),
                'status' => 'active'
            ]);
        }

        // 5. Agents & Users (8 records)
        $regions = ['North America', 'EMEA', 'APAC', 'LATAM', 'Middle East'];
        for ($i = 0; $i < 8; $i++) {
            $user = User::create([
                'name' => 'Agent ' . ($i + 1),
                'email' => 'agent' . ($i + 1) . '@nexus.com',
                'password' => Hash::make('password'),
                'role' => 'agent'
            ]);

            Agent::create([
                'user_id' => $user->id,
                'region' => $regions[rand(0, 4)],
                'performance_rating' => ['A+', 'A', 'B+'][rand(0, 2)],
                'total_commission' => rand(5000, 50000),
                'joining_date' => Carbon::now()->subMonths(rand(6, 24)),
                'commission_percentage' => rand(3, 10)
            ]);
        }

        // 6. Clients (20 records)
        $companies = ['TechNova', 'GlobalLink', 'Skyline Dynamics', 'CoreSystems', 'Vertex IT', 'BlueWave', 'OmniCorp', 'InnoVentures', 'PrimeAlpha', 'Zenith Global'];
        for ($i = 0; $i < 20; $i++) {
            Client::create([
                'agent_id' => rand(1, 8),
                'name' => 'Contact ' . ($i + 1),
                'email' => 'client' . ($i + 1) . '@' . strtolower(str_replace(' ', '', $companies[rand(0, 9)])) . '.com',
                'phone' => '+1 (800) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'company' => $companies[rand(0, 9)],
                'address' => 'Corporate Plaza ' . rand(1, 100) . ', City Center'
            ]);
        }

        // 7. Invoices (50 records)
        for ($i = 0; $i < 50; $i++) {
            $amount = rand(500, 15000);
            $tax = $amount * 0.15;
            $discount = ($i % 5 == 0) ? ($amount * 0.10) : 0;

            Invoice::create([
                'client_id' => rand(1, 20),
                'invoice_number' => 'INV-2024-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'amount' => $amount,
                'tax_amount' => $tax,
                'discount_amount' => $discount,
                'due_date' => Carbon::now()->addDays(rand(-30, 60)),
                'status' => ['paid', 'unpaid', 'pending', 'cancelled'][rand(0, 3)]
            ]);
        }

        // 8. Inventory (30 records)
        $categories = ['Hardware', 'Software Licenses', 'Office Supplies', 'Networking', 'Security Systems'];
        $products = ['MacBook Pro 14', 'Dell Precision', 'Office 365 License', 'Cisco Router', 'Ergonomic Chair', 'Ubiquiti AP', 'Firewall Appliance', 'Keyboard Mech', 'Ultrawide Monitor', 'UPS 1500VA'];
        for ($i = 0; $i < 30; $i++) {
            Inventory::create([
                'product_name' => $products[rand(0, 9)] . ' (Gen ' . ($i + 1) . ')',
                'sku' => 'SKU-' . rand(1000, 9999) . '-' . $i,
                'category' => $categories[rand(0, 4)],
                'description' => 'High-performance ' . strtolower($categories[rand(0, 4)]) . ' optimized for enterprise environments.',
                'quantity' => rand(0, 100),
                'min_threshold' => rand(5, 15),
                'supplier' => 'Nexus Preferred Vendor ' . rand(1, 5),
                'unit_price' => rand(100, 3500)
            ]);
        }

        // 9. Attendance (Seed last 30 days)
        $employees = Employee::all();
        foreach ($employees as $emp) {
            for ($d = 0; $d < 30; $d++) {
                $date = Carbon::now()->subDays($d);
                if ($date->isWeekend()) continue;

                Attendance::create([
                    'employee_id' => $emp->id,
                    'date' => $date,
                    'check_in' => '08:' . rand(45, 59) . ':00',
                    'check_out' => '17:' . rand(00, 30) . ':00',
                    'status' => (rand(1, 100) > 90) ? 'late' : 'present'
                ]);
            }
        }
    }
}
