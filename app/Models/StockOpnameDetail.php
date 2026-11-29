<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockOpnameDetail extends Model {
    public $timestamps = false;
    protected $fillable = ['stock_opname_id','item_id','system_quantity','physical_quantity','difference'];
    public function item() { return $this->belongsTo(Item::class); }
}
