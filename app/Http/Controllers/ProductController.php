<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'image' => ImageHelper::saveImage($request->image, 'images'),
            'stock'=> $request->stock,

        ]);

        return redirect()->back()->with('success', 'Product saved successfully!');
    
}

   public function index()
   {
     $products = Product::all();
     return view('product.index', compact('products'));
  }
   public function delete($id)
  {
      $product = Product::find($id);
      $product->delete();
      return redirect()->back()->with('success', 'delete successfully');
   }
   public  function edit($id)
    {
       $product = Product::find($id);
       return view('product.edit')->with('product', $product);
   }

   function update(Request $request)
   {
      $product = Product::find($request->id);
      if ($request->image != null) {
         $image = ImageHelper::saveImage($request->image ,'images');
      } else {
         $image = $product->image;
      }
      $product->update([
         'category_id' => $request->category_id,
         'name' => $request->name,
          'price' => $request->price,
         'image' => $image,
         'stock'=> $request->stock,
      ]);
      return redirect()->route('name_table');
   }

   public function home()
   {
     $products = Product::all();
     return view('home.showproducts', compact('products'));
  } 
  public function cart() {
   return view('home.cart');
  }
// for searchbar
  public function search(Request $request)
  {
      $query = trim($request->input('query')); 
  
      if (empty($query)) {
          return redirect()->back()->with('error', 'Please enter a search term.');
      }
      $products = Product::where('name', 'like', "%{$query}%")
          ->orWhere('price', 'like', "%{$query}%")
          ->get();
  
          if ($products->isEmpty()) {
            return view('search_results', ['products' => [], 'message' => 'No products found for your search.']);
      }
  
      return view('search_products', compact('products'));
  }
  
  public function getProductsByCategory($categoryId)
  {
      $products = Product::where('category_id', $categoryId)->get();
  
      return response()->json($products);
  }
}

