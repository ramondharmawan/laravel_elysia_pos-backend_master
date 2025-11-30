<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\StockHistory;

class StockController extends Controller
{
    //add stock
    public function addStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'outlet_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);

        $stock = Stock::create([
            'product_id' => $request->product_id,
            'outlet_id' => $request->outlet_id,
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Stock added successfully',
            'data' => $stock,
        ], 201);
    }

    //update stock
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|string',
            'note' => 'required|string',
        ]);

        $stock = Stock::find($id);

        if ($request->type == 'add') {
            $stock->quantity += $request->quantity;
        } else {
            $stock->quantity -= $request->quantity;
        }
        $stock->save();

        $history = StockHistory::create([
            'stock_id' => $stock->id,
            'quantity' =>   $request->quantity,
            'current_stock' => $stock->quantity,
            'type' => $request->type,
            'reference' => $request->reference ?? '',
            'user' => $request->user()->name,
            'note' => $request->note,
        ]);

        return response()->json([
            'message' => 'Stock updated successfully',
            'data' => $history,
        ], 200);
    }

    //get stocks for business
    public function getStocks(Request $request)
    {
        $user = $request->user();
        $outletIds = \App\Models\Outlet::where('business_id', $user->business_id)->pluck('id');
        $stocks = Stock::whereIn('outlet_id', $outletIds)->with('product', 'outlet')->get();

        return response()->json([
            'data' => $stocks,
        ]);
    }

    //get stock by id
    public function getStock($id)
    {
        $stock = Stock::with('product', 'outlet')->find($id);

        return response()->json([
            'data' => $stock,
        ]);
    }

    //delete stock
    public function deleteStock($id)
    {
        $stock = Stock::find($id);
        $stock->delete();

        return response()->json([
            'message' => 'Stock deleted successfully',
        ]);
    }
}
