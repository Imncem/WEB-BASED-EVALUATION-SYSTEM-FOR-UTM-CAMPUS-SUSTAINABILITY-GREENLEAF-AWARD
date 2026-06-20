<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Indicator;
use App\Models\Section;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ptjUser = User::where('role', UserRole::Ptj->value)->first();

        $sections = collect(config('utmcs.sections'))->map(function (array $section, int $index) {
            return Section::updateOrCreate(
                ['slug' => $section['slug']],
                [
                    'name' => $section['name'],
                    'description' => $section['description'] ?? null,
                    'max_score' => $section['max_score'] ?? null,
                    'sort_order' => $index,
                ]
            );
        })->keyBy('slug');

        if ($ptjUser) {
            $submission = Submission::updateOrCreate(
                ['user_id' => $ptjUser->id, 'ptj_name' => 'Contoh Fakulti'],
                [
                    'status' => 'draft',
                    'dean_name' => 'Prof. Demo',
                    'vot_number' => 'VOT-123',
                    'faculty_details' => 'Contoh fakulti untuk UTMCS.',
                    'submitted_at' => now(),
                ]
            );

            foreach (config('utmcs.sections') as $section) {
                foreach ($section['indicators'] as $index => $indicator) {
                    Indicator::updateOrCreate(
                        [
                            'submission_id' => $submission->id,
                            'indicator_key' => $indicator['key'],
                        ],
                        [
                            'section_id' => $sections[$section['slug']]->id,
                            'title' => $indicator['title'],
                            'response_type' => $indicator['response_type'],
                            'response' => 'Contoh maklum balas',
                            'items' => $indicator['response_type'] === 'list' ? ['Item contoh 1'] : null,
                            'sdg_tag' => 'SDG 11 - Sustainable Cities & Communities',
                            'comment' => 'Contoh komen',
                            'max_score' => $indicator['max_score'] ?? null,
                            'sort_order' => $index,
                        ]
                    );
                }
            }
        }
    }
}
