<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

final class FilterValues
{
    /** Accept both legacy scalar filters and lists from multi-select controls. */
    public static function validated(Request $request, array $fields): array
    {
        $values = [];
        $rules = [];
        foreach ($fields as $key => [$max,$rule]) {
            $input = Arr::wrap($request->input($key));
            if (! $input) {
                continue;
            }
            $values[$key] = $input;
            $rules[$key] = ['array', 'list', 'max:'.$max];
            $rules[$key.'.*'] = ['required', 'distinct', ...(is_string($rule) ? explode('|', $rule) : $rule)];
        }

        return Validator::make($values, $rules)->validate();
    }
}
