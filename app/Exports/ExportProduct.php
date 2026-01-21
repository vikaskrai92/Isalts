<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExportProduct implements FromCollection,WithHeadings,ShouldAutoSize,WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
       
        return Item::with('extras','item_images')->get();
        
    }
    public function map($item): array
    {
        $newextras =[];
        $newimages = [];
        $newextrasprice =[];
        if(!empty($item->extras))
        {
            foreach($item->extras as $extras)
            {
               $newextras[] = $extras->name;
               $newextrasprice[] = $extras->price;
            }
        }
        if(!empty($item->item_images))
        {
            foreach($item->item_images as $image)
            {
               $newimages[] = $image->image_name;
            }
        }
        return[
            $item->cat_id,
            $item->subcat_id,
            $item->item_name,
            implode('|',$newimages),
            $item->original_price,
            $item->price,
            $item->item_description,
            $item->tax,
            $item->stock_management,
            $item->qty,
            $item->min_order,
            $item->max_order,
            $item->low_qty,
            implode('|',$newextras),
            implode('|',$newextrasprice),
            $item->item_type,
        ];
    }
    public function headings(): array
    {
        return [
            'category_id',
            'sub_category_id',
            'item_name',
            'image',
            'original_price',
            'selling_price',
            'item_description',
            'tax',
            'stock_management',
            'qty',
            'min_order',
            'max_order',
            'low_qty',
            'extra_name',
            'extra_price',
            'item_type',
        ];
    }
}
