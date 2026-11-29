<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Item extends Model {
    protected $fillable = ['code', 'name', 'category_id', 'unit_id', 'minimum_stock', 'current_stock', 'is_active', 'description'];
    protected function casts(): array { return ['is_active' => 'boolean', 'minimum_stock' => 'integer', 'current_stock' => 'integer']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function unit(): BelongsTo { return $this->belongsTo(Unit::class); }
}
