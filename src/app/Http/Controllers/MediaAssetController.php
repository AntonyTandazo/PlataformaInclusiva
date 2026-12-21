<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class MediaAssetController extends Controller
{
    /**
     * Store a newly uploaded media asset.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:webm,mp4,ogg,aac,jpeg,png,jpg|max:20480',
            'alt_text' => 'required|string|max:255',
            'disk' => ['required', Rule::in(['local', 's3'])],
        ]);

        $file = $request->file('file');
        $originalExtension = $file->extension();
        $safeFileName = Str::uuid().'.'.$originalExtension;

        // Fault tolerance: try the requested disk first and, if it is down,
        // fall back to the local disk instead of failing the whole request.
        $stored = $this->storeWithFallback($file, $validated['disk'], $safeFileName);

        if ($stored === null) {
            return back()
                ->withInput()
                ->withErrors(['file' => 'No se pudo guardar el archivo en este momento. Inténtalo de nuevo más tarde.']);
        }

        // The disk and path that were really used (they may differ from the request).
        [$disk, $path] = $stored;
        $usedFallback = $disk !== $validated['disk'];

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
            'license' => 'Pendiente de autorización', // Default license
        ]);

        return redirect()
            ->route('courses.index')
            ->with('success', $usedFallback
                ? 'Medio subido exitosamente. El almacenamiento remoto no estaba disponible y se guardó en el almacenamiento local.'
                : 'Medio subido exitosamente.')
            ->with('mediaAssetId', $mediaAsset->id);
    }

    /**
     * Store the file on the requested disk, falling back to the local disk
     * when that disk fails (for example, the remote S3 bucket is unreachable).
     *
     * @return array{0: string, 1: string}|null [disk used, relative path] or null if every disk failed
     */
    private function storeWithFallback(UploadedFile $file, string $requestedDisk, string $fileName): ?array
    {
        // Order of attempts: requested disk first, local disk as the safety net.
        foreach (array_unique([$requestedDisk, 'local']) as $disk) {
            try {
                $path = 'media/'.$fileName;
                $directory = $disk === 's3' ? 'public' : 'private';

                if (Storage::disk($disk)->putFileAs($directory, $file, $path) === false) {
                    throw new RuntimeException("Could not write the file to the [{$disk}] disk.");
                }

                return [$disk, $directory.'/'.$path];
            } catch (Throwable $e) {
                // Leave a trace and try the next disk.
                Log::warning('Media upload failed on a storage disk', [
                    'disk' => $disk,
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return null;
    }

    /**
     * Show the form for uploading a media asset.
     */
    public function create()
    {
        return view('mediaassets.upload');
    }
}
