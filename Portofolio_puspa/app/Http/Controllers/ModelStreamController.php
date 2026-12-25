<?php

namespace App\Http\Controllers;

use App\Models\ThreeDModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModelStreamController extends Controller
{
    public function stream(Request $request, string $slug): StreamedResponse
    {
        $model = ThreeDModel::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $path = $model->file_path;

        if (!$path || !Storage::disk('models')->exists($path)) {
            abort(404, 'Model file not found.');
        }

        $fullPath = Storage::disk('models')->path($path);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $mimeType = match ($extension) {
            'glb' => 'model/gltf-binary',
            'gltf' => 'model/gltf+json',
            default => 'application/octet-stream',
        };

        return response()->stream(function () use ($fullPath) {
            $stream = fopen($fullPath, 'rb');
            while (!feof($stream)) {
                echo fread($stream, 8192);
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => filesize($fullPath),
            'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}