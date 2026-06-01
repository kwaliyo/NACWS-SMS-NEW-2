<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSetSeeder extends Seeder
{
    /**
     * @var array<string, array<int, string>>
     */
    private array $sets = [
        'BCC' => [
            'BCC 03/22',
            'BCC 04/23',
            'BCC 05/23',
            'BCC 06/23',
            'BCC 07/24',
            'BCC 08/24',
            'BCC 09/24',
            'BCC 10/25',
            'BCC 11/25',
            'BCC 12/25',
            'BCC 13/25',
        ],
        'IC3' => [
            'IC3 02/22',
            'IC3 03/22',
            'IC3 04/23',
            'IC3 05/23',
            'IC3 06/23',
            'IC3 07/24',
            'IC3 08/24',
            'IC3 09/24',
            'IC3 10/24',
            'IC3 11/25',
            'IC3 12/25',
            'IC3 13/25',
        ],
        'IC2' => [
            'IC2 01/24',
            'IC2 02/25',
        ],
    ];

    public function run(): void
    {
        foreach ($this->sets as $courseCode => $courseSetCodes) {
            $course = Course::query()->firstWhere('code', $courseCode);

            if ($course === null) {
                continue;
            }

            foreach ($courseSetCodes as $code) {
                $course->courseSets()->updateOrCreate([
                    'code' => $code,
                ], [
                    'status' => 'planned',
                ]);
            }
        }
    }
}
