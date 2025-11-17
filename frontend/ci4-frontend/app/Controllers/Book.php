<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Book extends Controller
{
    private $apiURL = "http://127.0.0.1:8000/api/books";

    public function index()
    {
        $client   = \Config\Services::curlrequest();
        $response = $client->get($this->apiURL);
        $data['books'] = json_decode($response->getBody(), true);

        return view('book_index', $data);
    }

    public function tambah()
    {
        return view('book_tambah');
    }

    public function simpan()
    {
        $client = \Config\Services::curlrequest();

        $client->post($this->apiURL, [
            'form_params' => [
                'judul'   => $this->request->getPost('judul'),
                'penulis' => $this->request->getPost('penulis'),
                'penerbit'=> $this->request->getPost('penerbit'),
                'tahun'   => $this->request->getPost('tahun'),
                'halaman' => $this->request->getPost('halaman'),
                'kategori'=> $this->request->getPost('kategori'),
                'isbn'    => $this->request->getPost('isbn'),
                'status'  => $this->request->getPost('status'),
            ]
        ]);

        return redirect()->to('/buku');
    }

    public function edit($id)
    {
        $client   = \Config\Services::curlrequest();
        $response = $client->get($this->apiURL . '/' . $id);
        $data['book'] = json_decode($response->getBody(), true);

        return view('book_edit', $data);
    }

    public function update($id)
    {
        $client = \Config\Services::curlrequest();

        $client->put($this->apiURL . '/' . $id, [
            'form_params' => [
                'judul'   => $this->request->getPost('judul'),
                'penulis' => $this->request->getPost('penulis'),
                'penerbit'=> $this->request->getPost('penerbit'),
                'tahun'   => $this->request->getPost('tahun'),
                'halaman' => $this->request->getPost('halaman'),
                'kategori'=> $this->request->getPost('kategori'),
                'isbn'    => $this->request->getPost('isbn'),
                'status'  => $this->request->getPost('status'),
            ]
        ]);

        return redirect()->to('/buku');
    }

    public function hapus($id)
    {
        $client = \Config\Services::curlrequest();
        $client->delete($this->apiURL . '/' . $id);

        return redirect()->to('/buku');
    }
}
