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
        $animations = [
            ['name' => 'Daisy', 'video' => 'uploads/animations/videos/daisy.mp4'],
            ['name' => 'Lily (Fox)', 'video' => 'uploads/animations/videos/lily-fox.mp4'],
            ['name' => 'Oscar (Dog)', 'video' => 'uploads/animations/videos/oscar-dog.mp4'],
            ['name' => 'Rocket (Dog)', 'video' => 'uploads/animations/videos/rocket-dog.mov'],
            ['name' => 'Luna (Unicorn)', 'video' => 'uploads/animations/videos/unicorn.mp4'],
            ['name' => 'Luna Spreads Her Magic', 'video' => 'uploads/animations/videos/luna-spreads-her-magic.mp4'],
            ['name' => "Daisy's Surprise", 'video' => 'uploads/animations/videos/daisys-surprise.mp4'],
            ['name' => "Rosie's Ants", 'video' => 'uploads/animations/videos/rosies-ants.mp4'],
            ['name' => 'Milo Makes Things Better', 'video' => 'uploads/animations/videos/milo-makes-things-better.mp4'],
            ['name' => 'Leo Lends a Hand and Tail', 'video' => 'uploads/animations/videos/leo-lends-a-hand-and-tail.mp4'],
        ];

        foreach ($animations as $animation) {
            $path = public_path($animation['video']);

            Animation::updateOrCreate(['video' => $animation['video']], [
                'name' => $animation['name'],
                'video_size' => File::exists($path) ? File::size($path) : null,
            ]);
        }
    }
}
