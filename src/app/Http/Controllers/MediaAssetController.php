<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MediaAssetController extends Controller
{
    /**
     * Store a newly uploaded media asset.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:webm,mp4,ogg,aac,jpeg,png,jpg,svg|max:20480',
            'alt_text' => 'required|string|max=255',
            'disk' => ['required', Rule::in(['local', 's3'])],
        ]);

        $file = $request->file('file');
        $originalExtension = $file->getClientOriginalExtension();
        $safeFileName = Str::uuid() . '.' . $originalExtension;
        
        // Determine storage path based on disk type
        $disk = $validated['disk'];
        $path = 'media/' . $safeFileName;

        // Store the file
        $file->storeAs(
            $disk === 's3' ? 'public' : 'private',
            $path,
            $disk
        );

        // Get MIME type
        $mimeType = $file->getMimeType();
        $duration = null;
        if ($file->isValid() && in_array($mimeType, ['video/mp4', 'video/webm', 'audio/mpeg', 'audio/ogg'])) {
            // Try to get duration using ffprobe if available
            // For now, we'll leave it null
        }

        // Create media asset record
        $mediaAsset = MediaAsset::create([
            'disk' => $disk,
            'path' => $path,
            'mime' => $mimeType,
            'alt_text' => $validated['alt_text'],
            'transcript' => null, // Will be filled manually or via transcription service
            'credit' => 'Usuario Conecta', // Default, can be edited
            'license' => 'CC BY-SA 4.0', // Default license
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Medio subido exitosamente.')
            ->with('mediaAssetId', $mediaAsset->id);
    }

    /**
     * Show the form for uploading a media asset.
     */
    public function create()
    {
        return view('mediaassets.upload');
    }
}