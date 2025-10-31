<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class DataController extends Controller
{
    public function produkData(Request $request)
    {
        if ($request->ajax()) {
            $data = Produk::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    $url = asset('storage/products/' . $row->thumbnail);
                        return '
                                <div class="text-center">
                                    <img src="' . $url . '"
                                        alt="' . e($row->produk) . '"
                                        width="120"
                                        class="img-thumbnail">
                                </div>
                            ';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('products.edit', $row->uuid) . '" class="btn btn-sm btn-outline-info">Edit</a>
                        <button class="btn btn-sm btn-outline-danger delete-button" data-uuid="' . $row->uuid . '">Hapus</button>
                    ';
                })
                ->rawColumns(['thumbnail', 'action'])
                ->make(true);
        }

        abort(404);
    }

}
