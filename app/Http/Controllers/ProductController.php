<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = DB::table("products")->get();
        return view('product', compact('products'));
    }

    /**
     * Delete a single product.
     */
    public function destroy($id)
    {
        DB::table("products")->where('id', $id)->delete(); 
        return response()->json(['success' => "Product Deleted Successfully.", 'tr'=>'tr_'.$id]);
    }

    /**
     * Delete all selected products.
     */
    public function deleteAll(Request $request)
    {
        $ids = $request->ids;
        DB::table("products")->whereIn('id', explode(",", $ids))->delete();
        return response()->json(['success' => "Products Deleted Successfully."]);
    }
}
