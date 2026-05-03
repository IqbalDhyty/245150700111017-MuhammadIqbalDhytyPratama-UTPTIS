<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class inicontrollerdhyty extends Controller
{
    private static $products = [
    ['id' => 1, 'name' => 'Laptop', 'price' => 15000000, 'stock' => 10],
    ['id' => 2, 'name' => 'Mouse', 'price' => 200000, 'stock' => 50],
    ['id' => 3, 'name' => 'Keyboard', 'price' => 300000,'stock' => 20]
];


    public function index() {
        return response()->json(self::$products, 200);
     }

    public function show($id) {
        $product = collect(self::$products)->firstWhere('id', (int)$id);
        
        if (!$product) {
            return response()->json(["message" => "Item dengan ID $id tidak Ditemukan"], 404);
        }
        return response()->json($product, 200);
    }

public function store(Request $request) {
    
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

       return response()->json([
            'message' => 'Produk berhasil ditambahkan (Mock data ygy)',
            'data' => array_merge(['id' => 3], $validated)
        ], 201);
    }

public function update(Request $request, $id) {
        if ($id > 3) { 
            return response()->json(["message" => "Item dengan ID $id tidak Ditemukan"], 404);
        }

        return response()->json([
            'message' => "Produk dengan ID $id berhasil diupdate (Mock data)",
            'data' => $request->all()
        ], 200);
    }

    public function updateStock(Request $request, $id) {
        if ($id > 2) {
            return response()->json(["message" => "Item dengan ID $id tidak Ditemukan"], 404);
        }

        return response()->json([
            'message' => "Stok produk ID $id berhasil diperbarui (Mock Data)",
            'new_stock' => $request->stock
        ], 200);
    }


    public function destroy($id) {
        if ($id > 3) {
            return response()->json(["message" => "Item dengan ID $id tidak Ditemukan"], 404);
        }

        return response()->json([
            'message' => "Produk dengan ID $id berhasil dihapus (Mock data)"
        ], 200);
    }
}
