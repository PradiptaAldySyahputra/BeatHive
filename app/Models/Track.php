<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Track extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'slug', 'artist', 'genre_id', 
        'bpm', 'musical_key', 'mood', 'tags', 'description', 
        'duration_seconds', 'release_date', 'is_published', 
        'status', 'rejection_reason', // NEW: Moderation
        'cover_path', 'preview_path', 'bundle_path', 
    ];

    protected $casts = ['is_published' => 'boolean'];

    // SCOPES
    public function scopeApproved($query) {
        return $query->where('status', 'approved')->where('is_published', true);
    }
    public function scopePending($query) {
        return $query->where('status', 'pending');
    }

    // RELATIONS
    public function user() { return $this->belongsTo(User::class); }
    public function genre() { return $this->belongsTo(Genre::class); }
    
    // ACCESSORS (URL)
    public function getCoverUrlAttribute() {
        if (empty($this->cover_path)) return asset('assets/compiled/svg/favicon.svg');
        return asset('storage/' . str_replace('storage/', '', $this->cover_path));
    }
    public function getPreviewUrlAttribute() {
        return $this->preview_path ? asset('storage/' . str_replace('storage/', '', $this->preview_path)) : null;
    }
}