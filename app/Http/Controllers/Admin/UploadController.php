<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    use AdminHelpers;

    public function __invoke(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        $this->validateMn($request, [
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
        ], ['file' => 'Image']);

        $file = $request->file('file');
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $name = now()->format('Ymd').'-'.Str::random(20).'.'.$ext;
        $path = $file->storeAs('uploads', $name, 'public');

        return response()->json(['url' => '/storage/'.$path]);
    }
}
