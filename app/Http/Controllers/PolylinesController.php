<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PolylinesModel;

class PolylinesController extends Controller
{
    protected $polylines;

    public function __construct()
    {
        $this->polylines = new polylinesModel();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate(
            [
                'geometry_polyline' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // ← wajib diisi
            ],
            [
                // pesan validasi description
                'geometry_polyline.required' => 'Geometry polyline harus diisi.',
                'name.required' => 'Nama harus diisi.',
                'name.string' => 'Nama harus berupa string.',
                'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
                'description.required' => 'Deskripsi harus diisi.',
                'description.string' => 'Deskripsi harus berupa string.',
                'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter.',
                'image.nullable' => 'Gambar tidak boleh kosong.',
                'image.image' => 'Gambar harus berupa gambar.',
                'image.mimes' => 'Gambar harus berupa gambar JPEG, PNG, atau JPG.',
                'image.max' => 'Gambar tidak boleh lebih dari 2MB.',
            ]
        );


        //membuat direktori baru
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        //mengupload gambar
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_point." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = null;
        }

        $data = [
            'geom' => $request->geometry_polyline,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $name_image,
        ];

        // simpan data ke database
        if (!$this->polylines->create($data)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal menyimpan data polyline.');
        }

        // kembali ke halaman peta
        return redirect()->route('peta')
            ->with('success', 'Data polyline berhasil disimpan.');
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
        $data = [
            'title' => 'Edit Polyline',
            'id' => $id,
        ];

        return view('map-edit-polylines', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validasi update
        $request->validate(
            [
                'geometry' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ],
            [
                // pesan validasi description
                'geometry.required' => 'Geometry point harus diisi.',
                'name.required' => 'Nama harus diisi.',
                'name.string' => 'Nama harus berupa string.',
                'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
                'description.required' => 'Deskripsi harus diisi.',
                'description.string' => 'Deskripsi harus berupa string.',
                'description.max' => 'Deskripsi tidak boleh lebih dari 255 karakter.',
                'image.nullable' => 'Gambar tidak boleh kosong.',
                'image.image' => 'Gambar harus berupa gambar.',
                'image.mimes' => 'Gambar harus berupa gambar JPEG, PNG, atau JPG.',
                'image.max' => 'Gambar tidak boleh lebih dari 2MB.',
            ]
        );

        //membuat direktori baru
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        $image_old = $this->polylines->find($id)->image;

        //mengupload gambar
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_point." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = $image_old;
        }

        //menghapus Gambar sebelumnya
        if ($image_old != null) {
            if (file_exists('./storage/images/' . $image_old)) {
                unlink('./storage/images/' . $image_old);
            }
        }

        $data = [
            'geom' => $request->geometry,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $name_image,
        ];

        //dd($data);

        // simpan data ke database
        if (!$this->polylines->find($id)->update($data)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal memperbarui data Polyline.');
        }

        // kembali ke halaman peta
        return redirect()->route('peta')
            ->with('success', 'Data polyline berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //mencari nama file gambar
        $image = $this->polylines->find($id)->image;

        //menghapus file gambar jika ada
        if ($image != null) {
            if (file_exists('./storage/images/' . $image)) {
                unlink('./storage/images/' . $image);
            }
        }

        //menghapus data dari database
        if (!$this->polylines->destroy($id)) {
            return redirect()->route('peta')
                ->with('error', 'Gagal menghapus data polylines.');
        }

        //kembali ke halaman peta
        return redirect()->route('peta')
            ->with('success', 'Data polylines berhasil dihapus.');
    }
}
