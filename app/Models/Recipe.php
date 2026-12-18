<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Recipe extends Model
{
    protected $fillable = ['user_id','category_id','title','slug','description','ingredients','instructions','cooking_time','is_default'];
    protected function casts(): array { return ['ingredients' => 'array', 'instructions' => 'array', 'is_default' => 'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function scopeVisibleTo($query, User $user) { return $query->where(fn($q) => $q->where('is_default', true)->orWhere('user_id', $user->id)); }
}
