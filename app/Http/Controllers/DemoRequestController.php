<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DemoRequestController extends Controller
{
    public function store(Request $request)
    {
        // honeypot: bots fill this hidden field
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name'          => 'required|string|max:120',
            'phone'         => ['required', 'string', 'max:30', 'regex:/^[0-9+\s\-()]{9,20}$/'],
            'business_type' => 'required|string|max:60',
            'message'       => 'nullable|string|max:1000',
        ]);

        DB::table('demo_requests')->insert($data + [
            'ip'         => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('DantePOS demo request', $data);

        return response()->json(['ok' => true]);
    }
}
