<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departments;
use Illuminate\Support\Str;

class GenerateDepartmentSlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Departments::all();

        foreach ($departments as $department) {
            if (empty($department->slug)) {
                $department->slug = Str::slug($department->name);
                $department->save();
            }
        }
    }
}
