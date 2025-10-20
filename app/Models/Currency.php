<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'name',
        'symbol',
        'code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'code' => 'required|string|size:3|unique:currencies,code',
            'is_active' => 'boolean',
        ];
    }

    public static function updateRules(int $id): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'symbol' => 'sometimes|string|max:10',
            'code' => 'sometimes|string|size:3|unique:currencies,code,'.$id,
            'is_active' => 'sometimes|boolean',
        ];
    }
}
