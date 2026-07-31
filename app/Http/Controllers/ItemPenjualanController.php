<?php

namespace App\Http\Controllers;

use App\Models\ItemPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class ItemPenjualanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:produk,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        try {
            DB::transaction(function () use ($request) {

                $sale = Penjualan::where('user_id', Auth::id())
                    ->where('status', 'OPEN')
                    ->firstOrFail();

                $product = Produk::lockForUpdate()->findOrFail($request->product_id);

                if ($product->stok < $request->quantity) {
                    throw new Exception('Produk stok tidak mencukupi');
                }

                // kurangi stok
                $product->decrement('stok', $request->quantity);

                // ambil / buat item
                $item = ItemPenjualan::where('penjualan_id', $sale->id)
                    ->where('produk_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if ($item) {
                    $item->kuantitas += $request->quantity;
                } else {
                    $item = new ItemPenjualan([
                        'penjualan_id' => $sale->id,
                        'produk_id'    => $product->id,
                        'kuantitas'    => $request->quantity,
                        'harga_satuan' => $product->harga_jual,
                    ]);
                }

                $item->subtotal = $item->kuantitas * $item->harga_satuan;
                $item->save();

                // update total penjualan
                $sale->update([
                    'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
                ]);
            });
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, ItemPenjualan $itemPenjualan)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            DB::transaction(function () use ($request, $itemPenjualan) {

                $produk   = $itemPenjualan->produk()->lockForUpdate()->first();
                $selisih  = $request->quantity - $itemPenjualan->kuantitas;

                if ($selisih > 0) {
                    if ($produk->stok < $selisih) {
                        throw new Exception('Stok tidak mencukupi');
                    }
                    $produk->decrement('stok', $selisih);
                }

                if ($selisih < 0) {
                    $produk->increment('stok', abs($selisih));
                }

                $itemPenjualan->update([
                    'kuantitas' => $request->quantity,
                    'subtotal'  => $request->quantity * $itemPenjualan->harga_satuan
                ]);

                $itemPenjualan->penjualan->update([
                    'total_pembayaran' =>
                        $itemPenjualan->penjualan->itemPenjualan()->sum('subtotal')
                ]);
            });
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Item diperbarui');
    }

    public function destroy(ItemPenjualan $itemPenjualan)
    {
        DB::transaction(function () use ($itemPenjualan) {

            $produk = $itemPenjualan->produk;
            $sale   = $itemPenjualan->penjualan;

            $produk->increment('stok', $itemPenjualan->kuantitas);
            $itemPenjualan->delete();

            $sale->update([
                'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
            ]);
        });

        return back()->with('success', 'Item dihapus');
    }
}