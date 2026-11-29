<?php

namespace App\Infrastructure\Persistence;

use App\Application\Contracts\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

final class DatabaseDocumentNumberGenerator implements DocumentNumberGenerator
{
    public function next(string $type, string $date): string
    {
        $period = date('Ym', strtotime($date));
        if (!in_array($type, ['BM', 'BK', 'SO'], true)) {
            throw new \InvalidArgumentException('Jenis nomor dokumen tidak dikenal.');
        }
        DB::table('document_sequences')->upsert(
            [['type'=>$type,'period'=>$period,'last_number'=>0,'created_at'=>now(),'updated_at'=>now()]],
            ['type','period'],
            ['updated_at']
        );
        $sequenceRow = DB::table('document_sequences')->where('type',$type)->where('period',$period)->lockForUpdate()->first();
        $sequence = ((int) $sequenceRow->last_number) + 1;
        DB::table('document_sequences')->where('id',$sequenceRow->id)->update(['last_number'=>$sequence,'updated_at'=>now()]);
        $prefix = "{$type}-{$period}-";
        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
