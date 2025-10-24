<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use App\Models\Prescription;

class Patient extends Model
{
    protected $guarded = [];
    /**
     * Get all of the comments for the Patient
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'patient_id', 'id');
    }
}
