<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_service_name', 'customer_service_whatsapp', 
        'school_name', 'hero_title', 'hero_subtitle'
    ];
}