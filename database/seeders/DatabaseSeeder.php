<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Equipment;
use App\Models\Demand;
use App\Models\Maintenance;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===============================
        // 1️⃣ إنشاء الأدوار Roles
        // ===============================
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $technicianRole = Role::firstOrCreate(['name' => 'technician']);

        // ===============================
        // 2️⃣ إنشاء الأقسام Departments
        // ===============================
        $itDept = Department::create([
            'name' => 'DAP',
            'type' => 'direction',
        ]);

        $maintenanceDept = Department::create([
            'name' => 'Informatique',
            'parent_department_id' => $itDept->id,
            'type' => 'service',
        ]);

        // ===============================
        // 3️⃣ إنشاء الموظفين Employees
        // ===============================
        $employee1 = Employee::create([
            'name' => 'Ali Ben Salah',
            'registration_number' => '260001',
            'department_id' => $itDept->id,
        ]);

        $employee2 = Employee::create([
            'name' => 'Sara Khelifi',
            'registration_number' => '260002',
            'department_id' => $maintenanceDept->id,
        ]);

        Employee::factory(5)->create([
            'department_id' => $maintenanceDept->id,
        ]);

        // ===============================
        // 4️⃣ إنشاء المستخدمين Users
        // ===============================

        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@local.me',
            'password' => Hash::make('password'),
            'employee_id' => $employee1->id,
            'remember_token' => Str::random(10),
        ]);
        $superAdmin->assignRole($superAdminRole); // 🔥 مطابق لـ config/filament-shield.php

        // Admin
        $adminUser = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'system@local.me',
            'password' => Hash::make('password'),
            'employee_id' => $employee2->id,
        ]);
        $adminUser->assignRole($adminRole);

        // Regular users
        $users = User::factory(2)->create([
            'employee_id' => $employee2->id,
        ]);
        foreach ($users as $u) {
            $u->assignRole($userRole);
        }

        // ===============================
        // 5️⃣ إنشاء الأجهزة Equipments
        // ===============================
        $equipment1 = Equipment::create([
            'inventory_number' => 'EQ-001',
            'category' => 'it',
            'type' => 'Laptop',
            'status' => 'active',
            'location' => 'Bureau 101',
            'assigned_employee_id' => $employee1->id,
        ]);

        $equipment2 = Equipment::create([
            'inventory_number' => 'EQ-002',
            'category' => 'furniture',
            'type' => 'Bureau en bois',
            'status' => 'active',
            'location' => 'Salle 3',
            'assigned_employee_id' => $employee2->id,
        ]);

        Equipment::factory(10)->create();

        // ===============================
        // 6️⃣ إنشاء الطلبات Demands
        // ===============================
        $demand = Demand::create([
            'reference_number' => 'DEM-001',
            'title' => 'Réparation ordinateur portable',
            'type' => 'maintenance',
            'requested_by_employee_id' => $employee1->id,
            'status' => 'pending',
            'description' => 'Le PC ne démarre plus correctement.',
        ]);

        Demand::factory(10)->create();

        // ===============================
        // 7️⃣ إنشاء الصيانة Maintenance
        // ===============================
        Maintenance::create([
            'reference_number' => 'MAIN-001',
            'equipment_id' => $equipment1->id,
            'technician_user_id' => $superAdmin->id,
            'related_demand_id' => $demand->id,
            'type' => 'corrective',
            'description' => 'Remplacement du disque dur.',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subDay(),
            'status' => 'completed',
        ]);

        Maintenance::factory(10)->create();

        // ===============================
        // 8️⃣ صلاحيات إضافية (اختياري)
        // ===============================
        Permission::firstOrCreate(['name' => 'view dashboard']);
        Permission::firstOrCreate(['name' => 'manage equipments']);
        Permission::firstOrCreate(['name' => 'manage users']);
        Permission::firstOrCreate(['name' => 'manage departments']);
        Permission::firstOrCreate(['name' => 'manage maintenance']);

        $adminRole->givePermissionTo(['view dashboard', 'manage users', 'manage equipments']);
        $technicianRole->givePermissionTo(['view dashboard', 'manage equipments']);
        $userRole->givePermissionTo(['view dashboard']);
        $superAdminRole->givePermissionTo(Permission::all());

        // ===============================
        // ✅ معلومات في الطرفية
        // ===============================
        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('👤 Super Admin login: admin@local.me / password');
    }
}
