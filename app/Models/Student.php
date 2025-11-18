<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    protected $fillable = ['name','email','age','city'];


    protected function name(): Attribute
    {
        return Attribute::make(
            get:fn($value) =>ucwords($value),
            set: fn($value) => strtolower($value), 
        );
        
    }

    protected function email(): Attribute 
    {
        return Attribute::make(
            get:fn($value)=>strtolower($value),
            set:fn($value) => strtolower($value),

        );
    }
    protected function city(): Attribute 
    {
        return Attribute::make(
            get:fn($value)=>ucfirst($value),
            set:fn($value) => strtolower($value),
        );
    }
}
