<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar category.
     */
    public function showAll()
    {
        $data = Category::orderBy('category_id', 'asc')->paginate(3);

        return view('show.category', [
            'data' => $data,
        ]);
    }

    /**
     * Form tambah category.
     */
    public function formInsert()
    {
        return view('insert.category');
    }

    /**
     * Simpan category baru.
     */
    public function create(Request $req)
    {
        $validation = $req->validate([
            'category_id' => 'required|string|unique:category,category_id|max:4', // input dengan nama category_id
            'nama_category' => 'required|string|max:255', // input dengan nama nama_category
        ]);

        try {
            Category::create($validation); // insert data sesuai dengan form input

            return redirect('/show-category')
                ->with('status', 'Data category Berhasil di Tambahkan');
            // jika berhasil redirect ke show-category dengan memberikan session status

        } catch (\Throwable $th) {
            return redirect('/insert-category')
                ->with('status', 'Data category Gagal di Tambahkan');
            // jika gagal redirect ke insert-category dengan memberikan session status
        }
    }

    /**
     * Form edit category.
     */
    public function formEdit(string $id)
    {
        $data = Category::find($id);
        // mencari data yang sesuai dengan parameter id agar valuenya nanti dapat di set sesuai yang dipilih

        if (! $data) {
            return redirect('/show-category')->with('status', 'Data category tidak ditemukan');
        }

        return view('edit.category', [
            'data' => $data,
        ]);
    }

    /**
     * Update category.
     */
    public function edit(Request $req)
    {
        $category = Category::find($req->input('category_id'));
        // cari data yang sesuai dengan input category_id

        if (! $category) {
            return redirect('/show-category')->with('status', 'Data category tidak ditemukan');
        }

        $validation = $req->validate([ // handle validasi data dari form
            'category_id' => 'required|string|max:4', // input dengan nama category_id
            'nama_category' => 'required|string|max:255', // input dengan nama nama_category
        ]);

        try {
            $category->update($validation); // data yang sudah sesuai akan di update sesuai dengan isi inputan baru

            return redirect('/show-category')->with('status', 'Data category Berhasil di Tambahkan');
            // jika berhasil redirect ke show-category dengan memberikan session status
        } catch (\Throwable $th) {
            return redirect('/insert-category')->with('status', 'Data category Gagal di Tambahkan');
            // jika gagal redirect ke insert-category dengan memberikan session status
        }
    }

    /**
     * Hapus category.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return redirect('/show-category')->with('status', 'Data category tidak ditemukan');
        }

        try {
            $category->delete();

            return redirect('/show-category')->with('status', 'Data category berhasil dihapus');
        } catch (\Throwable $th) {
            return redirect('/show-category')->with('status', 'Data category gagal dihapus');
        }
    }
}
