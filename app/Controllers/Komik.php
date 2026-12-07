<?php

namespace App\Controllers;

use App\Models\KomikModel;

class Komik extends BaseController
{
    protected $komikModel;

    public function __construct()
    {
        $this->komikModel = new KomikModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $komik   = ($keyword !== '')
            ? $this->komikModel->search($keyword)
            : $this->komikModel->getKomik();

        $data = [
            'title'   => 'Daftar Komik | Tania Kirana',
            'komik'   => $komik,
            'keyword' => $keyword,
        ];

        return view('komik/index', $data);
    }

    public function detail($slug)
    {
        $data = [
            'title' => 'Detail Komik | Tania Kirana',
            'komik' => $this->komikModel->getKomik($slug),
        ];

        if (empty($data['komik'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Judul komik ' . $slug . ' tidak ditemukan.');
        }

        return view('komik/detail', $data);
    }

    public function create()
    {
        helper('form');

        $data = [
            'title'      => 'Tambah Komik | Tania Kirana',
            'validation' => \Config\Services::validation(),
        ];

        return view('komik/create', $data);
    }

    public function save()
    {
        helper('form');

        if (! $this->validate([
            'judul' => [
                'rules'  => 'required|is_unique[komik.judul]',
                'errors' => [
                    'required'  => 'Judul komik harus diisi.',
                    'is_unique' => 'Judul komik sudah terdaftar.',
                ],
            ],
            'sampul' => [
                'rules'  => 'uploaded[sampul]|max_size[sampul,2048]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'uploaded' => 'Pilih file sampul terlebih dahulu.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.',
                    'is_image' => 'File yang dipilih harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus JPG, PNG, atau WEBP.',
                ],
            ],
        ])) {
            return view('komik/create', [
                'title'      => 'Tambah Komik | Tania Kirana',
                'validation' => \Config\Services::validation(),
            ]);
        }

        $fileSampul = $this->request->getFile('sampul');
        $namaSampul = $fileSampul->getRandomName();
        $fileSampul->move('img', $namaSampul);

        $slug = url_title($this->request->getVar('judul'), '-', true);

        $this->komikModel->save([
            'judul'    => $this->request->getVar('judul'),
            'slug'     => $slug,
            'penulis'  => $this->request->getVar('penulis') ?? '',
            'penerbit' => $this->request->getVar('penerbit') ?? '',
            'sampul'   => $namaSampul,
            'sinopsis' => $this->request->getVar('sinopsis') ?: null,
        ]);

        session()->setFlashdata('pesan', 'Data komik berhasil ditambahkan.');

        return redirect()->to('/komik');
    }

    public function edit($slug)
    {
        helper('form');

        $komik = $this->komikModel->getKomik($slug);
        if (empty($komik)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Judul komik ' . $slug . ' tidak ditemukan.');
        }

        $data = [
            'title'      => 'Ubah Komik | Tania Kirana',
            'validation' => \Config\Services::validation(),
            'komik'      => $komik,
        ];

        return view('komik/edit', $data);
    }

    public function update($id)
    {
        helper('form');

        $komikLama = $this->komikModel->find($id);
        if (empty($komikLama)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data komik tidak ditemukan.');
        }

        $ruleJudul = ($komikLama['judul'] === $this->request->getVar('judul'))
            ? 'required'
            : 'required|is_unique[komik.judul]';

        if (! $this->validate([
            'judul' => [
                'rules'  => $ruleJudul,
                'errors' => [
                    'required'  => 'Judul komik harus diisi.',
                    'is_unique' => 'Judul komik sudah terdaftar.',
                ],
            ],
            'sampul' => [
                'rules'  => 'max_size[sampul,2048]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'max_size' => 'Ukuran gambar maksimal 2MB.',
                    'is_image' => 'File yang dipilih harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus JPG, PNG, atau WEBP.',
                ],
            ],
        ])) {
            return view('komik/edit', [
                'title'      => 'Ubah Komik | Tania Kirana',
                'validation' => \Config\Services::validation(),
                'komik'      => $komikLama,
            ]);
        }

        $fileSampul = $this->request->getFile('sampul');
        if ($fileSampul && $fileSampul->getError() !== UPLOAD_ERR_NO_FILE) {
            $namaSampul = $fileSampul->getRandomName();
            $fileSampul->move('img', $namaSampul);
        } else {
            $namaSampul = $this->request->getVar('sampulLama') ?: $komikLama['sampul'];
        }

        $slug = url_title($this->request->getVar('judul'), '-', true);

        $this->komikModel->save([
            'id'       => $id,
            'judul'    => $this->request->getVar('judul'),
            'slug'     => $slug,
            'penulis'  => $this->request->getVar('penulis') ?? '',
            'penerbit' => $this->request->getVar('penerbit') ?? '',
            'sampul'   => $namaSampul,
            'sinopsis' => $this->request->getVar('sinopsis') ?: null,
        ]);

        session()->setFlashdata('pesan', 'Data komik berhasil diperbarui.');

        return redirect()->to('/komik/' . $slug);
    }

    public function delete($id)
    {
        $this->komikModel->delete($id);
        session()->setFlashdata('pesan', 'Data komik berhasil dihapus.');

        return redirect()->to('/komik');
    }
}
