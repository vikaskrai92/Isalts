<?php

namespace App\Imports;

use App\Models\Item;
use App\Models\ItemImages;
use App\Models\Extra;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Str;

class ProductImport implements ToCollection, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    // public function model(array $row)
    // {
        
    //     return new Item([
    //         'cat_id'=>$row['cat_id'],
    //         'subcat_id'=>$row['subcat_id'],
    //         'item_name'=>$row['item_name'],
    //         'slug'=> Str::slug($row['item_name'] . ' ' , '-').'-'.Str::random(5),
    //         'price'=>$row['price'],
    //         'item_description'=>$row['item_description'],
    //         'preparation_time'=>$row['prepration_time'],
    //         'tax'=>$row['tax'],
    //     ]);
    // }

    // public function headingRow(): int
    // {
    //     return 1;
    // }
    public function collection(Collection $rows)
    {
        try {
            foreach ($rows as $row) {
                
                $item = new Item();
                $item->cat_id = $row['category_id'];
                $item->subcat_id = $row['subcategory_id'];
                $item->image = 'item.png';
                $item->slug = Str::slug($row['item_name'] . ' ', '-') . '-' . Str::random(5);
                $item->item_name = $row['item_name'];
                $item->price = $row['selling_price'];
                $item->original_price = $row['original_price'];
                $item->tax = $row['tax'];
                $item->item_description = $row['item_description'];
                $item->stock_management = $row['stock_management'];
                $item->qty =  $row['stock_management'] == 1 ? $row['qty'] : 0;
                $item->min_order = $row['stock_management'] == 1 ? $row['min_order'] : 0;
                $item->max_order = $row['stock_management'] == 1 ? $row['max_order'] : 0;
                $item->low_qty = $row['stock_management'] == 1 ? $row['low_qty'] : 0;
                $item->is_imported = 1;
                if($row['extra_name'] !="" && $row['extra_name'] !=null)
                {
                    $item->has_extras = 1;
                }else{
                    $item->has_extras = 2;
                }
                $item->has_variation = 2;
                $item->item_type = $row['item_type'];
                $item->save();
               
                if ($row['image'] != "" && $row['image'] != null) {
                    $images = explode('|', $row['image']);
                    foreach ($images as $image) {
                        $productimage = new ItemImages();
                        $url =  strtok($image, '?');
                        $filename = basename($url);
                        $productimage->item_id = $item->id;
                        $productimage->image = preg_replace('/\s+/', '', $filename);
                        $productimage->is_imported = 1;
                        $productimage->save();
                    }
                }
                $extra_name = explode('|', $row['extra_name']);
                $extra_price = explode('|', $row['extra_price']);
                if ($row['extra_name'] != "" && $row['extra_name'] != null) {
                    foreach ($extra_name as $key => $extraname) {
                        $extra = new Extra();
                        $extra->name = $extraname;
                        $extra->item_id = $item->id;
                        $extra->price = $extra_price[$key] == "" || $extra_price[$key] == null ? 0 : $extra_price[$key];
                        $extra->save();
                    }
                }
            }
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
        
    }

    public function headingRow(): int
    {
        return 1;
    }
}


