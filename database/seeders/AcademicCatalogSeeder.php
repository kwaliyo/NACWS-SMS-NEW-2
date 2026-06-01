<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class AcademicCatalogSeeder extends Seeder
{
    /**
     * @var array<string, array<int, string>>
     */
    private array $catalog = [
        'BCC' => [
            'Networking Fundamentals',
            'Python Programming',
            'System Administration',
            'Ethical Hacking Essentials',
            'Introduction to AI',
            'Cyber Law',
        ],
        'IC2' => [
            'OSINT',
            'Network Security',
            'Ethical Hacking',
            'Incident Response',
            'SOC Operations',
        ],
        'IC3' => [
            'Level 1',
            'Level 2',
            'Level 3',
        ],
    ];

    public function run(): void
    {
        foreach ($this->catalog as $code => $modules) {
            $course = Course::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $code, 'is_active' => true],
            );

            foreach ($modules as $index => $moduleName) {
                $course->modules()->updateOrCreate(
                    ['name' => $moduleName],
                    ['sort_order' => $index + 1, 'is_active' => true],
                );
            }
        }
    }
}
