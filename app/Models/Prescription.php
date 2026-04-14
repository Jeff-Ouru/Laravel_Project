<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id',
        'patient_name',
        'drug_name',
        'dosage',
        'quantity',
        'prescribed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'prescribed_at' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
