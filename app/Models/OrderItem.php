<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model {
    protected $guarded = ['id'];
    public function order() { return $this->belongsTo(Order::class); }
    public function track() { return $this->belongsTo(Track::class); }
    public function soundEffect() { return $this->belongsTo(SoundEffect::class); }
    public function license() { return $this->belongsTo(SoundLicense::class, 'sound_license_id'); }
}