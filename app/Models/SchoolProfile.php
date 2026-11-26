<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $table = 'school_profile';

    protected $fillable = [
        'name', 'npsn', 'address', 'phone', 'email', 'logo',
        'vision', 'mission', 'principal_welcome', 'principal_name', 'principal_photo',
        'accreditation',
    ];

    public static function instance(): self
    {
        return static::firstOrCreate([], [
            'name' => 'SDN 2 Karangsari',
        ]);
    }
}
