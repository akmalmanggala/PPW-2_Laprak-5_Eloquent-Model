<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $penulis = Buku::select('penulis')->distinct()->get();
    $nama_penulis = $request->input('penulis', 'all');
    $cari = $request->input('cari', '');

    $query = Buku::query();
    
    if ($nama_penulis !== 'all') {
        $query->where('penulis', $nama_penulis);
    }

    if ($cari !== '') {
        $query->where('judul', 'like', '%' . $cari . '%');
    } 

    $data_top = Buku::orderBy('id', 'desc')->take(5)->get();
    $data_buku = $query->get();
    $jumlah_buku = Buku::count();
    $total_harga = Buku::sum('harga');
    $max_harga = Buku::max('harga');
    $min_harga = Buku::min('harga');
    return view('buku.index', compact('data_buku', 'data_top', 'jumlah_buku', 'total_harga', 'penulis', 'nama_penulis', 'cari', 'max_harga', 'min_harga'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $buku = new Buku();
        $buku->judul = $request->input('judul');
        $buku->penulis = $request->input('penulis');
        $buku->harga = $request->input('harga');
        $buku->tgl_terbit = $request->input('tgl_terbit');
        $buku->save();

        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.    
     */
    public function edit(string $id)
    {   
        $buku = Buku::find($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);
        $buku->update($request->all());

        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::find($id);
        if ($buku) {
            $buku->delete();
        }
        return redirect()->route('buku.index');
    }
}
