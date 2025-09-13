<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Container\Attributes\DB as AttributesDB;
use Illuminate\Support\Facades\DB as FacadesDB;

class HomeController extends Controller
{
    public function home()
    {
        $products = Product::all();
        return view('home.index', compact('products'));
    }

}