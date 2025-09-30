<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departments;
use App\Models\Links;

class DepartmentsAndLinksSeeder extends Seeder
{
    public function run()
    {
        // Insert departments without specifying id (auto increment)
        $departments = [
            ['name' => 'HR', 'slug' => 'hr'],
            ['name' => 'IT', 'slug' => 'it'],
            ['name' => 'Marketing', 'slug' => 'marketing'],
            ['name' => 'Sales', 'slug' => 'sales'],
            ['name' => 'Finance', 'slug' => 'finance'],
            ['name' => 'Operations', 'slug' => 'operations'],
            ['name' => 'Legal', 'slug' => 'legal'],
        ];

        $deptIds = [];
        foreach ($departments as $dept) {
            $createdDept = Departments::updateOrCreate(['name' => $dept['name']], $dept);
            $deptIds[$dept['name']] = $createdDept->id;
        }

        // Insert links using the actual department ids
        $links = [
            ['name' => 'HR Portal', 'url' => 'https://hr.company.com', 'department_id' => $deptIds['HR']],
            ['name' => 'Employee Handbook', 'url' => 'https://docs.company.com/handbook', 'department_id' => $deptIds['HR']],
            ['name' => 'Payroll System', 'url' => 'https://payroll.company.com', 'department_id' => $deptIds['HR']],
            ['name' => 'IT Support Ticket', 'url' => 'https://support.it.company.com', 'department_id' => $deptIds['IT']],
            ['name' => 'Network Drive', 'url' => 'https://drive.company.com', 'department_id' => $deptIds['IT']],
            ['name' => 'Software Licenses', 'url' => 'https://licenses.company.com', 'department_id' => $deptIds['IT']],
            ['name' => 'Marketing Dashboard', 'url' => 'https://marketing.company.com/dashboard', 'department_id' => $deptIds['Marketing']],
            ['name' => 'Social Media Tools', 'url' => 'https://social.company.com', 'department_id' => $deptIds['Marketing']],
            ['name' => 'Brand Guidelines', 'url' => 'https://brand.company.com', 'department_id' => $deptIds['Marketing']],
            ['name' => 'Sales CRM', 'url' => 'https://crm.sales.company.com', 'department_id' => $deptIds['Sales']],
            ['name' => 'Lead Tracker', 'url' => 'https://leads.company.com', 'department_id' => $deptIds['Sales']],
            ['name' => 'Client Portal', 'url' => 'https://clients.company.com', 'department_id' => $deptIds['Sales']],
            ['name' => 'Finance Reports', 'url' => 'https://finance.company.com/reports', 'department_id' => $deptIds['Finance']],
            ['name' => 'Budget Tracker', 'url' => 'https://budget.company.com', 'department_id' => $deptIds['Finance']],
            ['name' => 'Expense Reimbursement', 'url' => 'https://expenses.company.com', 'department_id' => $deptIds['Finance']],
            ['name' => 'Operations Manual', 'url' => 'https://ops.company.com/manual', 'department_id' => $deptIds['Operations']],
            ['name' => 'Supply Chain', 'url' => 'https://supply.company.com', 'department_id' => $deptIds['Operations']],
            ['name' => 'Quality Control', 'url' => 'https://qc.company.com', 'department_id' => $deptIds['Operations']],
            ['name' => 'Legal Documents', 'url' => 'https://legal.company.com', 'department_id' => $deptIds['Legal']],
            ['name' => 'Compliance Portal', 'url' => 'https://compliance.company.com', 'department_id' => $deptIds['Legal']],
        ];

        foreach ($links as $link) {
            Links::create($link);
        }
    }
}