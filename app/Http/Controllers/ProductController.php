<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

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

    // GET ALL
    #[OA\Get(
        path: "/api/products",
        tags: ["Products"],
        summary: "Menampilkan semua produk",
        responses: [
            new OA\Response(response: 200, description: "Berhasil")
        ]
    )]
    public function index()
    {
        return response()->json([
            "status" => "success",
            "data" => $this->productList
        ]);
    }

    // GET BY ID
    #[OA\Get(
        path: "/api/products/{id}",
        tags: ["Products"],
        summary: "Detail produk",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Ditemukan"),
            new OA\Response(response: 404, description: "Tidak ditemukan")
        ]
    )]
    public function show($id)
    {
        foreach ($this->productList as $item) {
            if ($item['id'] == $id) {
                return response()->json([
                    "status" => "success",
                    "data" => $item
                ]);
            }
        }

        return response()->json([
            "status" => "error",
            "message" => "Tidak ditemukan"
        ], 404);
    }

    // POST
    #[OA\Post(
        path: "/api/products",
        tags: ["Products"],
        summary: "Tambah produk",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nama","harga","stok","kategori"],
                properties: [
                    new OA\Property(property: "nama", type: "string"),
                    new OA\Property(property: "harga", type: "integer"),
                    new OA\Property(property: "stok", type: "integer"),
                    new OA\Property(property: "kategori", type: "string"),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Created")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'kategori' => 'required'
        ]);

        return response()->json([
            "status" => "success",
            "data" => $validated
        ], 201);
    }

    // PUT
    #[OA\Put(
        path: "/api/products/{id}",
        tags: ["Products"],
        summary: "Update produk",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Updated")
        ]
    )]
    public function update(Request $request, $id)
    {
        return response()->json([
            "status" => "success",
            "message" => "updated"
        ]);
    }

    #[OA\Patch(
    path: "/api/products/{id}",
    tags: ["Products"],
    summary: "Update sebagian data produk",
    parameters: [
        new OA\Parameter(
            name: "id",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        )
    ],
    responses: [
        new OA\Response(response: 200, description: "Produk berhasil diupdate sebagian"),
        new OA\Response(response: 404, description: "Produk tidak ditemukan")
    ]
)]

    public function updatePartial(Request $request, $id)
    {
        return response()->json([
            "status" => "success",
            "message" => "partial update"
        ]);
    }

   #[OA\Delete(
    path: "/api/products/{id}",
    tags: ["Products"],
    summary: "Hapus produk",
    parameters: [
        new OA\Parameter(
            name: "id",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        )
    ],
    responses: [
        new OA\Response(response: 200, description: "Produk berhasil dihapus"),
        new OA\Response(response: 404, description: "Produk tidak ditemukan")
    ]
)]

    public function destroy($id)
    {
        return response()->json([
            "status" => "success",
            "message" => "deleted"
        ]);
    }
}