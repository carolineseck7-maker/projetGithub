<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Exporte les produits avec les mêmes colonnes que l'import
 * (nom, description, photo, categorie) : le fichier téléchargé
 * peut donc être ré-importé tel quel.
 */
class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query()
    {
        return Product::query()->with('categorie')->orderBy('nom');
    }

    public function headings(): array
    {
        return ['nom', 'description', 'photo', 'categorie'];
    }

    public function map($product): array
    {
        return [
            $product->nom,
            $product->description,
            $product->photo,
            $product->categorie?->nom,
        ];
    }
}
