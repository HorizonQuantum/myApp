<?php

namespace App\Http\Controllers\Features;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        return view('features.borrowingManagement.index', [
            'role' => $request->user()->role,
            'page' => 'overview',
        ]);
    }

    public function detail(Request $request)
    {
        return view('features.borrowingManagement.index', [
            'role' => $request->user()->role,
            'page' => 'detail',
        ]);
    }

    public function create(Request $request)
    {
        return view('features.borrowingManagement.index', [
            'role' => $request->user()->role,
            'page' => 'create',
        ]);
    }
}
