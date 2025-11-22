<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:cashier');
    }

    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('reports.index', compact('products'));
    }

    public function generate(Request $request)
    {
        $from = $request->from ? date('Y-m-d 00:00:00', strtotime($request->from)) : now()->startOfMonth();
        $to = $request->to ? date('Y-m-d 23:59:59', strtotime($request->to)) : now();

        $query = StockMovement::with('product','user')->whereBetween('created_at', [$from, $to]);

        if ($request->type && in_array($request->type, ['in', 'out'])) {
            $query->where('type', $request->type);
        }

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        $rows = $query->orderBy('created_at', 'desc')->get();

        return view('reports.index', compact('rows'));
    }
}
