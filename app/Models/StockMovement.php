<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockMovement extends Model {
    protected $fillable = ['item_id','type','reference_type','reference_id','reference_number','quantity_in','quantity_out','balance','user_id','occurred_at'];
    protected function casts(): array { return ['occurred_at' => 'datetime']; }
    public function item() { return $this->belongsTo(Item::class); }
    public function user() { return $this->belongsTo(User::class); }
}
