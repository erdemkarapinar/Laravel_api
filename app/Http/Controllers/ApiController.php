<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function handle(Request $request)
    {
        return response()->json([
            'message' => 'Bu route Postman’den otomatik import edildi!',
            'method' => $request->method(),
            'path' => $request->path(),
            'data' => $request->all()
        ]);
    }
}
