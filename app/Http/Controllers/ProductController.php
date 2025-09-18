<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // return view('index');
        $products = Product::all();
        return view('index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated = $request->validate([
        'name' => 'required|min:2|max:60',  
        'price' => 'required|numeric|min:1',
        // 'description' => 'nullable|string',
    ]);


    // When don't use ORM
    //     DB::table('products')-> insert(
    // [
    // 'name'=>$validated['name'],
    // 'price'=>$validated['price']
    // ]);  

      // Create a new product using the validated data
      Product::create($validated);

      return redirect()->back()->with('message', 'Product entered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
      public function update(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
           'name'=> 'required|min:2|max:60',
            'price'=> 'required|numeric|min:1',
        ]);

        // Don't use model
        // DB::table('products')->where('id', $id)->update( ["name" => $validated['name'], "price" => $validated['price']] );

        // Update the product
        $Product = Product::findOrFail($id);
        $Product->update($validated);

        // Return a response or redirect
        return redirect()->back()->with('message', 'Book updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
      
        // DB::table('products')->where('id', $id)->delete(); 

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('message', 'Product deleted successfully.');
    }
}
