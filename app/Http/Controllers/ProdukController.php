<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(): View
    {
        $title = 'Pengelolaan Produk';
        return view('produk.index')->with('title', $title);
    }

    public function create(): View
    {

        $title = 'Tambah Produk';
        return view('produk.create')->with('title', $title);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'thumbnail' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'kategori'  => 'required|string|min:3',
            'produk'    => 'required|string|min:3',
            'harga'     => 'required|numeric|min:0',
            'stock'     => 'required|numeric|min:0',
        ]);

        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products', 0775, true);
        }

        $file = $request->file('thumbnail');
        $file->storeAs('products', $file->hashName(), 'public');

        Produk::create([
            'uuid'       => Str::uuid(),
            'thumbnail'  => $file->hashName(),
            'kategori'   => $request->kategori,
            'produk'     => $request->produk,
            'harga'      => $request->harga,
            'stock'      => $request->stock,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil disimpan!');
    }

    public function edit(string $uuid): View
    {
        $product = Produk::where('uuid', $uuid)->firstOrFail();
        $title = 'Edit Produk ' .$product->kategori;
        return view('produk.edit', compact('product'))
        ->with('title', $title);;
    }

    public function update(Request $request, string $uuid): RedirectResponse
    {
        $produk = Produk::where('uuid', $uuid)->firstOrFail();

        $request->validate([
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'kategori'  => 'required|string|min:3',
            'produk'    => 'required|string|min:3',
            'harga'     => 'required|numeric|min:0',
            'stock'     => 'required|numeric|min:0',
        ]);

        if (!Storage::exists('products')) {
            Storage::makeDirectory('products', 0775, true);
        }

        $thumbnail = $produk->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file->storeAs('products', $file->hashName(), 'public');

            if ($thumbnail && Storage::exists('products/' . $thumbnail)) {
                Storage::delete('products/' . $thumbnail);
            }

            $thumbnail = $file->hashName();
        }

        $produk->update([
            'thumbnail'  => $thumbnail,
            'kategori'   => $request->kategori,
            'produk'     => $request->produk,
            'harga'      => $request->harga,
            'stock'      => $request->stock,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $uuid): JsonResponse
    {
        $produk = Produk::where('uuid', $uuid)->firstOrFail();

        if ($produk->thumbnail && Storage::exists('products/' . $produk->thumbnail)) {
            Storage::delete('products/' . $produk->thumbnail);
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!',
        ]);
    }

}
