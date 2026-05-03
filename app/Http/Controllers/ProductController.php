<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private $productList = [
        [
            "id" => 1,
            "nama" => "Baju",
            "harga" => 100000,
            "stok" => 10,
            "kategori" => "Pakaian"
        ],
        [
            "id" => 2,
            "nama" => "Celana",
            "harga" => 120000,
            "stok" => 15,
            "kategori" => "Pakaian"
        ]
    ];

    public function index()
    {
        return response()->json([
            "status" => "success",
            "message" => "Daftar produk berhasil diambil",
            "data" => $this->productList
        ], 200);
    }

    public function show($id)
    {
        foreach ($this->productList as $item) {
            if ($item['id'] == $id) {
                return response()->json([
                    "status" => "success",
                    "message" => "Detail produk ditemukan",
                    "data" => $item
                ], 200);
            }
        }

        return response()->json([
            "status" => "error",
            "message" => "Produk dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|min:3',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'kategori' => 'required|string'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                "status" => "error",
                "message" => "Validasi gagal",
                "errors" => $e->errors()
            ], 422);
        }

        $newProduct = [
            "id" => count($this->productList) + 1,
            ...$validated
        ];

        return response()->json([
            "status" => "success",
            "message" => "Produk berhasil ditambahkan",
            "data" => $newProduct
        ], 201);
    }
    
    public function update(Request $request, $id)
{
    foreach ($this->productList as &$item) {
        if ($item['id'] == $id) {

            try {
                $validated = $request->validate([
                    'nama' => 'required|string|min:3|max:50',
                    'harga' => 'required|numeric|min:0',
                    'stok' => 'required|integer|min:0',
                    'kategori' => 'required|string'
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    "status" => "error",
                    "message" => "Validasi gagal",
                    "errors" => $e->errors()
                ], 422);
            }

            $item = array_merge($item, $validated);

            return response()->json([
                "status" => "success",
                "message" => "Produk berhasil diperbarui",
                "data" => $item
            ]);
        }
    }

    return response()->json([
        "status" => "error",
        "message" => "Produk tidak ditemukan"
    ], 404);
}

    public function updatePartial(Request $request, $id)
{
    foreach ($this->productList as &$item) {
        if ($item['id'] == $id) {

            $validated = $request->validate([
                'nama' => 'sometimes|string|min:3',
                'harga' => 'sometimes|numeric|min:0',
                'stok' => 'sometimes|integer|min:0',
                'kategori' => 'sometimes|string'
            ]);

            $item = array_merge($item, $validated);

            return response()->json([
                "status" => "success",
                "message" => "Produk berhasil diupdate sebagian",
                "data" => $item
            ]);
        }
    }

    return response()->json([
        "status" => "error",
        "message" => "Produk tidak ditemukan"
    ], 404);
}

    public function destroy($id)
    {
        foreach ($this->productList as $index => $item) {
            if ($item['id'] == $id) {
                unset($this->productList[$index]);

                return response()->json([
                    "status" => "success",
                    "message" => "Produk berhasil dihapus"
                ], 200);
            }
        }

        return response()->json([
            "status" => "error",
            "message" => "Produk tidak ditemukan"
        ], 404);
    }
}