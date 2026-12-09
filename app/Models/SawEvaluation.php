<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SawEvaluation extends Model
{
    use HasFactory;

    protected $table = 'saw_evaluations';

    protected $fillable = [
        'product_id',
        'criteria_id',
        'value',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(SawCriteria::class, 'criteria_id');
    }
}
