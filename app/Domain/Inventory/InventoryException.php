<?php

namespace App\Domain\Inventory;

use DomainException;

final class InventoryException extends DomainException
{
    public static function invalidQuantity(): self
    {
        return new self('Kuantitas barang harus lebih besar dari nol.');
    }

    public static function insufficientStock(string $itemName, int $available, int $requested): self
    {
        return new self("Stok {$itemName} tidak mencukupi. Tersedia {$available}, diminta {$requested}.");
    }

    public static function duplicateItem(): self
    {
        return new self('Barang yang sama tidak boleh dimasukkan dua kali dalam satu transaksi.');
    }

    public static function emptyDetails(): self
    {
        return new self('Transaksi harus memiliki minimal satu detail barang.');
    }
}
