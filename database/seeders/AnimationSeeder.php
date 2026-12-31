<?php

namespace Database\Seeders;

use App\Models\Animation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AnimationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Animation videos are tracked with Git LFS in public/uploads/animations/videos.
     */
    public function run(): void
    {
        $locales = ['ar', 'es', 'fr', 'hi', 'ru', 'zh'];

        $animations = [
            ['name' => 'Daisy', 'slug' => 'daisy', 'video' => 'uploads/animations/videos/daisy.mp4', 'has_translations' => false],
            ['name' => 'Lily (Fox)', 'slug' => 'lily-fox', 'video' => 'uploads/animations/videos/lily-fox.mp4', 'has_translations' => true],
            ['name' => 'Oscar (Dog)', 'slug' => 'oscar-dog', 'video' => 'uploads/animations/videos/oscar-dog.mp4', 'has_translations' => true],
            ['name' => 'Rocket (Dog)', 'slug' => 'rocket-dog', 'video' => 'uploads/animations/videos/rocket-dog.mov', 'has_translations' => true],
            ['name' => 'Luna (Unicorn)', 'slug' => 'unicorn', 'video' => 'uploads/animations/videos/unicorn.mp4', 'has_translations' => false],
            ['name' => 'Luna Spreads Her Magic', 'slug' => 'luna-spreads-her-magic', 'video' => 'uploads/animations/videos/luna-spreads-her-magic.mp4', 'has_translations' => true],
            ['name' => "Daisy's Surprise", 'slug' => 'daisys-surprise', 'video' => 'uploads/animations/videos/daisys-surprise.mp4', 'has_translations' => false],
            ['name' => "Rosie's Ants", 'slug' => 'rosies-ants', 'video' => 'uploads/animations/videos/rosies-ants.mp4', 'has_translations' => true],
            ['name' => 'Milo Makes Things Better', 'slug' => 'milo-makes-things-better', 'video' => 'uploads/animations/videos/milo-makes-things-better.mp4', 'has_translations' => false],
            ['name' => 'Leo Lends a Hand and Tail', 'slug' => 'leo-lends-a-hand-and-tail', 'video' => 'uploads/animations/videos/leo-lends-a-hand-and-tail.mp4', 'has_translations' => true],
        ];

        foreach ($animations as $data) {
            $path = public_path($data['video']);

            $animation = Animation::updateOrCreate(['video' => $data['video']], [
                'name' => $data['name'],
                'video_size' => File::exists($path) ? File::size($path) : null,
            ]);

            if ($data['has_translations']) {
                foreach ($locales as $locale) {
                    $translatedVideo = "uploads/animations/videos/{$data['slug']}_{$locale}.mp4";
                    $translatedPath = public_path($translatedVideo);

                    $animation->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'video' => $translatedVideo,
                            'video_size' => File::exists($translatedPath) ? File::size($translatedPath) : null,
                        ]
                    );
                }
            }
        }
    }
}
