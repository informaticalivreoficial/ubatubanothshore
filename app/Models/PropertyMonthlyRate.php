<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyMonthlyRate extends Model
{
    use HasFactory;

    protected $table = 'property_monthly_rates';

    protected $fillable = [
        'property_id',
        'month',
        'rental_value_couple',
        'value_aditional',
    ];

    protected $casts = [
        'month' => 'integer',
        'rental_value_couple' => 'float',
        'value_aditional' => 'float',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
