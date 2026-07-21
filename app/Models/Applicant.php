<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = [
        'national_id_number',
        'applicant_name',
        'email',
        'phone_number',
        'registration_center',
        'application_date',
        'status',
        'collection_location',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'application_date' => 'date',
        ];
    }
}
