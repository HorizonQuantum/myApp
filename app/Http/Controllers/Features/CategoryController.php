<?php

namespace App\Http\Controllers\Features;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        return view('features.categoryManagement.index', [
            'role' => $request->user()->role,
            'page' => 'overview',
        ]);
    }

    public function create(Request $request)
    {
        return view('features.categoryManagement.index', [
            'role' => $request->user()->role,
            'page' => 'create',
        ]);
    }
}
