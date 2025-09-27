<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FileUploadService;
use App\Services\ErrorHandlingService;

class ImageUploadController extends Controller
{
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
                'type' => 'required|in:hero,testimonial,course,profile'
            ]);

            $path = FileUploadService::validateAndStore(
                $request->file('image'),
                'image',
                $request->type . '-images'
            );

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path)
            ]);
        } catch (\Throwable $e) {
            $error = ErrorHandlingService::handleException($e, 'image_upload');
            return response()->json($error, 422);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate(['path' => 'required|string']);
            
            if (\Storage::disk('public')->exists($request->path)) {
                \Storage::disk('public')->delete($request->path);
            }

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false], 422);
        }
    }
}