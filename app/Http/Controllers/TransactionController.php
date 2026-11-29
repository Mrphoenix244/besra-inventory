<?php

namespace App\Http\Controllers;

use App\Application\Contracts\InventoryQueryRepository;
use App\Application\Services\InventoryService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(string $type, Request $request, InventoryQueryRepository $queries): View
    {
        $this->assertType($type);
        $filters=$request->only(['from','to','search']);
        $page=$queries->transactions($type,$filters,(int)$request->query('page',1));
        return view('transactions.index',compact('type','filters','page'));
    }
    public function create(string $type, InventoryQueryRepository $queries): View
    {
        $this->assertType($type);
        return view('transactions.form',['type'=>$type,'items'=>$queries->itemsForTransaction(),'suppliers'=>$type==='incoming'?$queries->suppliers():[]]);
    }
    public function store(string $type, Request $request, InventoryService $service): RedirectResponse
    {
        $this->assertType($type);
        $base=['date'=>['required','date'],'note'=>['nullable','string','max:1000'],'items'=>['required','array','min:1'],'items.*.item_id'=>['required','integer','exists:items,id'],'items.*.quantity'=>['required','integer','min:1']];
        $rules=$type==='incoming' ? $base+['supplier_id'=>['required','exists:suppliers,id']] : $base+['destination'=>['required','string','max:150']];
        $data=$request->validate($rules);
        try {
            $id=$type==='incoming' ? $service->recordIncoming($data,(int)$request->user()->id) : $service->recordOutgoing($data,(int)$request->user()->id);
            return redirect()->route('transactions.show',[$type,$id])->with('success','Transaksi berhasil disimpan dan stok telah diperbarui.');
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['transaction'=>$e->getMessage()]);
        }
    }
    public function show(string $type,int $id,InventoryQueryRepository $queries): View
    {
        $this->assertType($type);
        return view('transactions.show',['type'=>$type,'transaction'=>$queries->transaction($type,$id)]);
    }
    private function assertType(string $type): void { if(!in_array($type,['incoming','outgoing'],true)) abort(404); }
}
