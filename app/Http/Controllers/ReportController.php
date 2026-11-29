<?php

namespace App\Http\Controllers;

use App\Application\Contracts\InventoryQueryRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stock(Request $request, InventoryQueryRepository $queries): View
    {
        $filters=$request->only(['search','low_stock']);
        return view('reports.stock',['filters'=>$filters,'rows'=>$queries->stockReport($filters)]);
    }
    public function transaction(string $type,Request $request,InventoryQueryRepository $queries): View
    {
        if(!in_array($type,['incoming','outgoing'],true)) abort(404);
        $filters=$request->only(['from','to']);
        return view('reports.transactions',['type'=>$type,'filters'=>$filters,'rows'=>$queries->transactionReport($type,$filters)]);
    }
    public function stockCsv(Request $request,InventoryQueryRepository $queries): Response
    {
        $rows=$queries->stockReport($request->only(['search','low_stock']));
        $handle=fopen('php://temp','r+');
        fputcsv($handle,['Kode','Nama Barang','Kategori','Satuan','Stok','Stok Minimum','Status']);
        foreach($rows as $r) fputcsv($handle,array_map(
            fn($value)=>is_string($value) && preg_match('/^[=+\-@]/',$value) ? "'".$value : $value,
            [$r['code'],$r['name'],$r['category'],$r['unit'],$r['stock'],$r['minimum'],$r['status']]
        ));
        rewind($handle); $csv=stream_get_contents($handle); fclose($handle);
        return response("\xEF\xBB\xBF".$csv,200,['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename="laporan-stok-'.date('Ymd').'.csv"']);
    }
}
