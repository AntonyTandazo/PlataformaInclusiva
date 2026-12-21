<?php

namespace App\Modules\Learning;

use App\Models\Lesson;
use App\Models\LessonContent;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PracticeController
{
    public function support(Request $request, Lesson $lesson)
    {
        $data = $request->validate([
            'mode' => 'required|in:default,custom,off',
            'link' => ['exclude_unless:mode,custom', 'required', 'string', 'max:300', 'regex:~^https://(?:(?:www\.|m\.)?youtube\.com/(?:watch\?v=|shorts/|embed/)|youtu\.be/)[a-zA-Z0-9_-]{11}(?:[?&][^\s]*)?$~D'],
            'title' => 'exclude_unless:mode,custom|required|string|max:120',
            'credit' => 'exclude_unless:mode,custom|required|string|max:100',
            'summary' => 'exclude_unless:mode,custom|required|string|max:1500',
        ]);
        $lesson->youtube = match ($data['mode']) {
            'default' => null,
            'off' => [],
            'custom' => [
                'id' => substr(preg_split('/[?&]/', str_replace('watch?v=', '', $data['link']))[0], -11),
                'title' => $data['title'], 'credit' => $data['credit'], 'summary' => $data['summary'],
            ],
        };
        $lesson->save();

        return redirect()->route('practice', $lesson)->with('success', 'Video de apoyo actualizado.');
    }

    public function edit(Lesson $lesson)
    {
        $videos = MediaAsset::where('disk', 'local')->where('path', 'like', 'private/media/%')->whereIn('mime', ['video/mp4', 'video/webm'])->get();
        $exercise = $lesson->exercises()->where('position', 1)->first();
        $data = json_decode($exercise?->payload ?? '{}', true);
        $block = $lesson->lessonContents()->where('position', 1)->first();

        return view('practice', compact('lesson', 'videos', 'exercise', 'data', 'block'));
    }

    public function save(Request $request, Lesson $lesson)
    {
        $sign = $lesson->unit->course->language_type === 'sign_language';
        $values = $request->validate([
            'body' => 'required|string|max:12000',
            'prompt' => 'required|string|max:255',
            'options' => 'required|array|list|size:4',
            'options.*' => 'required|string|distinct|max:180',
            'correct' => 'required|integer|between:0,3',
            'video' => [Rule::requiredIf($sign), 'nullable', 'integer'],
            'credit' => [Rule::requiredIf($sign), 'nullable', 'string', 'max:255'],
            'license' => [Rule::requiredIf($sign), 'nullable', 'string', 'max:255'],
            'validated' => 'accepted',
        ]);
        abort_if($lesson->exercises()->where('position', 1)->where('type', 'match')->exists(), 409);
        DB::transaction(function () use ($lesson, $sign, $values) {
            $video = null;
            if ($sign) {
                $video = MediaAsset::where('disk', 'local')->where('path', 'like', 'private/media/%')->whereIn('mime', ['video/mp4', 'video/webm'])->findOrFail($values['video']);
                abort_unless(Storage::disk('local')->exists($video->path), 422);
                $video->update(['credit' => $values['credit'], 'license' => $values['license']]);
            }
            $lesson->lessonContents()->updateOrCreate(['position' => 1], ['type' => $sign ? 'video' : 'text', 'body' => $values['body'], 'media_asset_id' => $video?->id, 'transcript' => $sign ? $values['body'] : null, 'alt_text' => $video?->alt_text]);
            $lesson->exercises()->updateOrCreate(['position' => 1], ['type' => $sign ? 'sign_to_word' : 'choice', 'prompt' => $values['prompt'], 'payload' => json_encode(['options' => $values['options'], 'correct' => (int) $values['correct']]), 'xp_reward' => 5, 'hint' => null]);
        });

        return redirect()->route('admin.courses.index')->with('success', 'Práctica guardada.');
    }

    public function video(LessonContent $block)
    {
        $asset = $block->mediaAsset;
        abort_unless($block->lesson->unit->course->is_published && $asset && $asset->disk === 'local' && str_starts_with($asset->path, 'private/media/') && in_array($asset->mime, ['video/mp4', 'video/webm'], true), 404);
        $path = Storage::disk('local')->path($asset->path);
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => $asset->mime, 'Cache-Control' => 'private, no-store']);
    }
}
