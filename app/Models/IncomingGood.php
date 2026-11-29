<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class IncomingGood extends Model {
    protected $fillable = ['number','date','supplier_id','user_id','note'];
    protected function casts(): array { return ['date' => 'date']; }
    public function details() { return $this->hasMany(IncomingGoodDetail::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function user() { return $this->belongsTo(User::class); }
}
