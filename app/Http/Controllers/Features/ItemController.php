<?php

namespace App\Http\Controllers\Features;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        return view('features.itemManagement.index', [
            'role' => $request->user()->role,
            'page' => 'overview',
        ]);
    }

    public function create(Request $request)
    {
        return view('features.itemManagement.index', [
            'role' => $request->user()->role,
            'page' => 'create',
        ]);
    }

    public function detail(Request $request)
    {
        return view('features.itemManagement.index', [
            'role' => $request->user()->role,
            'page' => 'detail',
        ]);
    }
}
