<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Buku;
use App\Models\Category;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Book::with('category')->paginate(10);
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Category::all();
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok'         => 'required|integer|min:0',
            'categories_id'  => 'required|exists:categories,id',
        ]);

        Book::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Book $buku)
    {
        return view('buku.show', compact('buku'));
    }

    public function edit(Book $buku)
    {
        $kategori = Category::all();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Book $buku)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok'         => 'required|integer|min:0',
            'categories_id'  => 'required|exists:categories,id',
        ]);

        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Book $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
