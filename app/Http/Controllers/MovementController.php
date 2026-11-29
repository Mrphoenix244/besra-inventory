<?php

namespace App\Http\Controllers;

use App\Application\Contracts\InventoryQueryRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovementController extends Controller
{
    public function __invoke(Request $request, InventoryQueryRepository $queries): View
    {
        $filters=$request->only(['item_id','type','from','to']);
        return view('movements.index',['filters'=>$filters,'items'=>$queries->itemsForTransaction(),'page'=>$queries->movements($filters,(int)$request->query('page',1))]);
    }
}
