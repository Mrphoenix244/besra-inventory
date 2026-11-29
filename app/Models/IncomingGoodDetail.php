<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class IncomingGoodDetail extends Model {
    public $timestamps = false;
    protected $fillable = ['incoming_good_id','item_id','quantity'];
    public function item() { return $this->belongsTo(Item::class); }
}
