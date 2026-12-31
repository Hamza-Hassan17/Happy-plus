<?php

namespace App\Http\Controllers\API\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Animation;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AnimationController extends Controller
{
    public function getAnimationsData()
    {
        try {
            $animations = Animation::with('translations')->where('is_active', 'active')->get()
                ->map(fn ($item) => $this->format($item));

            return response()->json([
                'animations' => $animations,
            ], Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error('Get Animations Data failed', ['error' => $th->getMessage()]);
            return response()->json([
                'message' => __('Something went wrong!')
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getAnimation(string $id)
    {
        $animation = Animation::with('translations')->where('is_active', 'active')->find($id);

        if (!$animation) {
            return response()->json([
                'message' => __('Animation not found!')
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'animation' => $this->format($animation),
        ], Response::HTTP_OK);
    }

    // Name and video in the requested language (English fallback); stored paths become full URLs, missing files stay null.
    private function format(Animation $item): Animation
    {
        $locale = app()->getLocale();
        $translation = $locale === 'en' ? null : $item->translation($locale);
        $englishVideo = $item->video;
        $video = $translation?->video ?: $englishVideo;
        $videoPath = $video ? public_path($video) : null;

        $item->name = $translation?->name ?: $item->name;
        $item->language = $locale;
        $item->thumbnail = $item->thumbnail ? url($item->thumbnail) : null;
        $item->video_size = $translation?->video
            ? ($translation->video_size ?: ($videoPath && File::exists($videoPath) ? File::size($videoPath) : null))
            : ($item->video_size ?: ($videoPath && File::exists($videoPath) ? File::size($videoPath) : null));
        $item->video = $video ? url($video) : null;
        $item->video_language = $video ? ($translation?->video ? $locale : 'en') : null;
        $item->video_languages = collect($englishVideo ? ['en'] : [])
            ->merge($item->translations->whereNotNull('video')->pluck('locale'))
            ->values();
        $item->unsetRelation('translations');
        return $item;
    }
}
