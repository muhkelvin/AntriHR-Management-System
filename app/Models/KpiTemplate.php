<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'position_id',
        'title',
        'description',
        'weight_percent',
        'target_value',
        'unit',
    ];

    protected $casts = [
        'weight_percent' => 'decimal:2',
        'target_value' => 'decimal:2',
    ];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
