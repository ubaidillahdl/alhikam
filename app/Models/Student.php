<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'guardian_id',
    'nik',
    'family_card_number',
    'nisn',
    'bpjs_number',
    'full_name',
    'nickname',
    'gender',
    'birth_place',
    'birth_date',
    'child_order',
    'sibling_count',
    'father_nik',
    'father_name',
    'mother_nik',
    'mother_name',
    'medical_notes',
    'address',
    'village',
    'district',
    'regency',
    'province',
    'postal_code',
    'photo_path',
])]
class Student extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'child_order' => 'integer',
            'sibling_count' => 'integer',
        ];
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function registration(): HasOne
    {
        return $this->hasOne(Registration::class);
    }
}
