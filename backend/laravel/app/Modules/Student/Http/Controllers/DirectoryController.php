<?php

namespace App\Modules\Student\Http\Controllers;

use App\Modules\Student\Models\DirectoryEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DirectoryController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['kind' => ['required', Rule::in(array_keys(DirectoryEntry::TYPES))], 'q' => 'nullable|string|max:200']);
        $term = mb_strtolower($data['q'] ?? '');
        $query = DirectoryEntry::where('kind', $data['kind']);
        if ($term !== '') {
            $query->whereRaw("lower(label) like ? escape '!'", ['%'.strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']).'%']);
        }

        return response()->json(['data' => $query->orderBy('label')->limit(15)->pluck('label')]);
    }
}
