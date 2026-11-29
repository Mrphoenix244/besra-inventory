<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OutgoingGoodDetail extends Model {
    public $timestamps = false;
    protected $fillable = ['outgoing_good_id','item_id','quantity'];
    public function item() { return $this->belongsTo(Item::class); }
}
