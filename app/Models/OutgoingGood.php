<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OutgoingGood extends Model {
    protected $fillable = ['number','date','user_id','destination','note'];
    protected function casts(): array { return ['date' => 'date']; }
    public function details() { return $this->hasMany(OutgoingGoodDetail::class); }
    public function user() { return $this->belongsTo(User::class); }
}
