<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockOpname extends Model {
    protected $fillable = ['number','date','user_id','note'];
    protected function casts(): array { return ['date' => 'date']; }
    public function details() { return $this->hasMany(StockOpnameDetail::class); }
    public function user() { return $this->belongsTo(User::class); }
}
