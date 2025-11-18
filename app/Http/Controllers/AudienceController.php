<?php

namespace App\Http\Controllers;

use App\Models\Audience;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AudienceController extends Controller
{
    // GET /audiences?q=...
    public function index(Request $request)
    {
        $q = $request->query('q', null);

        $query = Audience::query();

        if ($q) {
            $query->where('name', 'like', "%{$q}%");
        }

        $items = $query->orderBy('name')->limit(50)->get(['id','name']);

        // return simple array of names for Tagify
        return response()->json($items->pluck('name'));
    }

    // POST /audiences
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191'
        ]);

        $name = trim($request->input('name'));

        // prevent duplication (case-insensitive)
        $existing = Audience::whereRaw('LOWER(name) = ?', [Str::lower($name)])->first();
        if ($existing) {
            return response()->json(['created' => false, 'name' => $existing->name], 200);
        }

        $aud = Audience::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);

        return response()->json(['created' => true, 'name' => $aud->name], 201);
    }
}
