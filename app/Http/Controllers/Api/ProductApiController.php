<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function lowStock() : JsonResponse {

        $products = Product::where('quantity', '<=', 10)->get();

        return response()->json([
            'status' => 'success',
            'count' => $products->count(),
            'products'=>$products,
        ]);

    } 
}
