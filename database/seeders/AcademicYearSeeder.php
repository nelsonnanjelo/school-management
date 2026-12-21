<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        AcademicYear::firstOrCreate(
            ['name' => '2027'],
            [
                'start_date' => '2027-01-01',
                'end_date'   => '2027-12-31',
                'is_current' => true,
            ]
        );

        echo "Academic Year Created!\n";
    }
}