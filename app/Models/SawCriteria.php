<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SawCriteria extends Model
{
    protected $table = 'saw_criteria';

    protected $fillable = [
        'code',
        'name',
        'type',
        'weight',
        'order',
    ];

    protected $casts = [
        'weight' => 'float',
        'order' => 'integer',
    ];

    public function evaluations()
    {
        return $this->hasMany(SawEvaluation::class, 'criteria_id');
    }
}