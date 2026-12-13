<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SawEvaluation extends Model
{
    protected $table = 'saw_evaluations';

    protected $fillable = [
        'product_id',
        'criteria_id',
        'value',
    ];

    protected $casts = [
        'value' => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function criteria()
    {
        return $this->belongsTo(SawCriteria::class, 'criteria_id');
    }
}