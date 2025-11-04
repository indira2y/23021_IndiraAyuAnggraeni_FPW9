<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Barryvdh\DomPDF\Facade\Pdf;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Export data produk ke file Excel.
     * Tambahan: Ada judul & header kolom.
     */
    public function exportExcel()
    {
        $products = Product::all(['id', 'product_name', 'unit', 'type', 'information', 'qty', 'producer']);

        $path = storage_path('app/products.xlsx');
        $writer = SimpleExcelWriter::create($path);

        // Tambahkan judul di baris pertama
        $writer->addRow(['DAFTAR PRODUK TOKO INDIRA']);
        $writer->addRow(['']);

        // Tambahkan header kolom
        $writer->addHeader(['ID', 'Nama Produk', 'Unit', 'Tipe', 'Informasi', 'Jumlah', 'Produsen']);

        // Tambahkan data produk
        foreach ($products as $product) {
            $writer->addRow([
                $product->id,
                $product->product_name,
                $product->unit,
                $product->type,
                $product->information,
                $product->qty,
                $product->producer,
            ]);
        }

        $writer->close();
        return response()->download($path)->deleteFileAfterSend(true);
    }

    /**
     * Export data produk ke PDF (pakai barryvdh/laravel-dompdf)
     */
    public function exportPdf()
    {
        $products = Product::all();

        $pdf = Pdf::loadView('master-data.product-master.products-pdf', [
            'products' => $products,
            'title' => 'LAPORAN DATA PRODUK - TOKO INDIRA',
            'date' => now()->format('d M Y'),
        ]);

        return $pdf->download('products.pdf');
    }

    /**
     * Export data produk ke JPG 
     */
    public function exportJpg()
    {
        $products = Product::all(['id', 'product_name', 'unit', 'qty']);

        $manager = new ImageManager(new Driver());

        $image = $manager->create(1000, 600)->fill('#ffffff');

        $y = 40;

        $image->text('LAPORAN DATA PRODUK - TOKO INDIRA', 50, $y, function ($font) {
            $font->size(26);
            $font->color('#0f5132');
            $font->align('left');
        });

        $y += 60;

        $image->text('ID   |   NAMA PRODUK   |   UNIT   |   QTY', 50, $y, function ($font) {
            $font->size(18);
            $font->color('#000');
        });

        $y += 30;

        foreach ($products as $product) {
            $text = "{$product->id}   |   {$product->product_name}   |   {$product->unit}   |   {$product->qty}";
            $image->text($text, 50, $y, function ($font) {
                $font->size(16);
                $font->color('#333');
            });
            $y += 25;
        }

        $path = storage_path('app/products.jpg');
        $image->save($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    /**
     * Tampilkan daftar produk (dengan pencarian & sorting)
     */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        $sortColumn = $request->get('sort');
        $sortDirection = $request->get('direction', 'asc');
        $allowedColumns = ['product_name', 'unit', 'type', 'information', 'qty', 'producer'];

        if ($sortColumn && in_array($sortColumn, $allowedColumns)) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        $data = $query->paginate(10);
        return view('master-data.product-master.index-product', compact('data'));
    }

    public function create()
    {
        return view('master-data.product-master.create-product');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|in:kg,ltr,pcs,box',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
        ]);

        Product::create($validated);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Produk berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Produk tidak ditemukan.');
    }
}
