<?php

namespace App\Models;

use CodeIgniter\Model;

class KomikModel extends Model
{
    protected $table = 'komik';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['judul', 'slug', 'penulis', 'penerbit', 'sampul', 'sinopsis'];

    public function getKomik($slug = false)
    {
        if ($slug === false) {
            return $this->findAll();
        }

        return $this->where(['slug' => $slug])->first();
    }

    public function search(string $keyword): array
    {
        return $this->groupStart()
            ->like('judul', $keyword)
            ->orLike('penulis', $keyword)
            ->orLike('penerbit', $keyword)
            ->groupEnd()
            ->findAll();
    }
}
