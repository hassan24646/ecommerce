<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function store(Request $request)
{
    $categories = $request->input('category');
    $productIds = $request->input('product_id');
    $products = $request->input('product');
    $quantities = $request->input('quantity');
    $prices = $request->input('price');
    $totals = $request->input('total');

    $sale = Sale::create([
        'total_amount' => array_sum($totals),
    ]);

    // Loop through items
    foreach ($products as $index => $productName) {
        // Save sale item
        SaleItem::create([
            'sale_id'    => $sale->id,
            'product_id' => $productIds[$index],
            'product'    => $productName,
            'category'   => $categories[$index],
            'quantity'   => $quantities[$index],
            'price'      => $prices[$index],
            'total'      => $totals[$index],
        ]);

        // Update product stock
        $product = Product::find($productIds[$index]);
        if ($product) {
            $product->stock -= $quantities[$index];
            $product->save();
        }
    }

    return redirect()->back()->with('success', 'Sale recorded and stock updated!');
}
public function show($id)
{
    $sale = Sale::findOrFail($id); // get sale record
    $saleItems = $sale->saleItems; // get related items via relationship

    return view('sale.saleitem', compact('sale', 'saleItems'));
}

}
