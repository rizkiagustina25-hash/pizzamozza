<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SawCriteria extends Model
{
    use HasFactory;

    protected $table = 'saw_criteria';

    protected $fillable = [
        'code',
        'name',
        'type',
        'weight',
        'order',
    ];

    public function evaluations(): HasMany
    {
        return $this->hasMany(SawEvaluation::class, 'criteria_id');
    }
}
