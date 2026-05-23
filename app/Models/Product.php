<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id', 'name', 'slug', 'type', 'description', 
        'price', 'stock', 'image', 'whatsapp_number', 
        'whatsapp_message', 'is_active'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = Str::slug($product->name) . '-' . rand(1000, 9999);
        });
        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name) . '-' . rand(1000, 9999);
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}