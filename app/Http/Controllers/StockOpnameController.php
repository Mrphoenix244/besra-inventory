<?php

namespace App\Http\Controllers;

use App\Application\Contracts\InventoryQueryRepository;
use App\Application\Services\InventoryService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request, InventoryQueryRepository $queries): View
    {
        $filters=$request->only(['from','to']);
        return view('stock-opnames.index',['filters'=>$filters,'page'=>$queries->stockOpnames($filters,(int)$request->query('page',1))]);
    }
    public function create(InventoryQueryRepository $queries): View
    {
        return view('stock-opnames.form',['items'=>$queries->itemsForTransaction()]);
    }
    public function store(Request $request, InventoryService $service): RedirectResponse
    {
        $data=$request->validate(['date'=>['required','date'],'note'=>['nullable','string','max:1000'],'items'=>['required','array','min:1'],'items.*.item_id'=>['required','integer','exists:items,id'],'items.*.physical_quantity'=>['required','integer','min:0']]);
        try {
            $id=$service->recordStockOpname($data,(int)$request->user()->id);
            return redirect()->route('stock-opnames.show',$id)->with('success','Stock opname berhasil disimpan.');
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['opname'=>$e->getMessage()]);
        }
    }
    public function show(int $id,InventoryQueryRepository $queries): View
    {
        return view('stock-opnames.show',['opname'=>$queries->stockOpname($id)]);
    }
}
