<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class BackendController extends Controller
{
    //
    public function dashboard(){
        return view("backend.dashboard");
    }

    public function viewproducts(){
        $products=Product::all();
        return view("backend.viewproducts",compact("products"));
    }

    public function addproducts(){
        return view("backend.addproducts");
    }

    public function stroeproduct(Request $req){

        $req->validate([
            "productname"=>"required",
            "price"=>"required|numeric",
            "image"=>"required|mimes:jpg,png,jpeg|max:2048"
        ]);

        $newproduct = new Product();
        $newproduct->productname = $req->productname;
        $newproduct->price = $req->price;
        $newproduct->description = $req->description;
        $newproduct->stock = $req->stock;



       if ($req->hasFile('image')) {
        $file = $req->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();

        // Store in storage/app/public/products automatically
        $file->storeAs('products', $filename, 'public');

        // Save filename in DB
        $newproduct->image = $filename;
    }



        // $newproduct->image = $path;
        $newproduct->save();

        return redirect("viewproducts")->with("success","Product added successfully");




    }

    public function editproductpage($id){
        $product = Product::find($id);
        return view("backend.editproductpage",compact("product"));
    }


     public function updateproduct(Request $req,$id){

        $newproduct = Product::find($id);
        $newproduct->productname = $req->productname;
        $newproduct->price = $req->price;
        $newproduct->description = $req->description;
        $newproduct->stock = $req->stock;



       if ($req->hasFile('image')) {
        $file = $req->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();

        // Store in storage/app/public/products automatically
        $file->storeAs('products', $filename, 'public');

        // Save filename in DB
        $newproduct->image = $filename;
    }



        // $newproduct->image = $path;
        $newproduct->update();

        return redirect("viewproducts")->with("success","Product added successfully");

    }


    public function deleteproduct($id){
        $product = Product::findOrFail($id);
        try {
    if ($product->image && Storage::disk('public')->exists('products/' . $product->image)) {
        Storage::disk('public')->delete('products/' . $product->image);
    }
    $product->delete();
     return redirect()->back()->with("success","Product deleted successfully");
} catch (\Exception $e) {
    return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
}



    }
}
