<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
class Book extends Model { protected $fillable=['category_id','title','author','language','cover_url','cover_color','description','stock','published_year']; public function category(): BelongsTo { return $this->belongsTo(Category::class); } public function loans(): HasMany { return $this->hasMany(Loan::class); } public function getAvailableAttribute(): bool { return $this->stock > $this->loans()->whereIn('status',['pending','borrowed'])->count(); } public function getCoverImageUrlAttribute(): string { $path=$this->cover_url ?: config('stitch_covers.'.max(0,((int)$this->id)-1)); if(blank($path)) return asset(config('stitch_covers.placeholder')); if(filter_var($path,FILTER_VALIDATE_URL)) return $path; $relative=ltrim(str_replace('\\','/',$path),'/'); if(str_starts_with($relative,'storage/')) return asset($relative); if(Storage::disk('public')->exists($relative)) return Storage::disk('public')->url($relative); return is_file(public_path($relative)) ? asset($relative) : asset(config('stitch_covers.placeholder')); } }
