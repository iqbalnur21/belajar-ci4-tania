<?php

namespace App\Controllers;

use App\Models\KomikModel;

class pages extends BaseController
{
    public function index()
    {
        $komikModel = new KomikModel();
        $semuaKomik = $komikModel->getKomik();

        $data = [
            'title'      => 'Home | Tania Kirana',
            'komik'      => array_slice($semuaKomik, 0, 4),
            'totalKomik' => count($semuaKomik),
        ];

        return view('pages/home', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'About | Tania Kirana',
        ];

        return view('pages/about', $data);
    }

    public function contact()
    {
        if ($this->request->getMethod() === 'POST') {
            $nama = trim((string) $this->request->getPost('nama'));
            session()->setFlashdata(
                'contact_pesan',
                'Terima kasih' . ($nama !== '' ? ', ' . $nama : '') . '. Pesan Anda telah diterima.'
            );

            return redirect()->to('/pages/contact');
        }

        $data = [
            'title' => 'Contact | Tania Kirana',
        ];

        return view('pages/contact', $data);
    }
}
