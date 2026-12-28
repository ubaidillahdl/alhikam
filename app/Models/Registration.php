<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'student_id',
    'registration_number',
    'school_level',
    'major',
    'origin_school',
    'graduation_year',
    'uniform_size',
    'practice_uniform_size',
    'registration_type',
    'dorm_block',
    'agreed_at',
])]
class Registration extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'agreed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function registrationPayments(): HasMany
    {
        return $this->hasMany(RegistrationPayment::class);
    }
}
