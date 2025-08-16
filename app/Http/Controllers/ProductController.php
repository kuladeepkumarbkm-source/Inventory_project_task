<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Show the form to import products
    public function create()
    {
        return view('products.import');
    }

    // Handle CSV import from frontend
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $rows = array_map('str_getcsv', file($path));

        // Skip header
        unset($rows[0]);

        foreach ($rows as $row) {
            Product::create([
                'name'  => $row[0] ?? '',
                'sku'   => $row[1] ?? '',
                'price' => $row[2] ?? 0
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Products imported successfully!');
    }
}
