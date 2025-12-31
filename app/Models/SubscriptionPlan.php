<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model {
    protected $fillable = ['name', 'slug', 'price', 'duration_days', 'features', 'description', 'is_active'];
    protected $casts = ['features' => 'array', 'price' => 'decimal:2', 'is_active' => 'boolean'];
}