<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;

class PrecacheManifestController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $shell = [
            '/',
            '/offline',
            '/icons/field_logger_192.png',
            '/icons/field_logger_512.png',
            Vite::asset('resources/js/app.js'),
            Vite::asset('resources/css/app.css'),
        ];

        return response()->json(
            ['version' => 1, 'urls' => $shell],
            200,
            ['Cache-Control' => 'no-cache, no-store, must-revalidate'],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }
}
