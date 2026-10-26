<?php

namespace App\Http\Controllers\Guest\Main;

use App\Http\Controllers\Controller;

class MainController extends Controller
{
    protected $data = [];

    public function __construct()
    {
        $this->data['title'] = 'Biro Bisnis dan Kerja Sama PLAI BMD - Kemitraan & Kolaborasi Industri';
        $this->data['description'] = 'Menghubungkan keahlian kampus dengan kebutuhan industri melalui pendidikan, riset terapan, layanan bisnis, dan kemitraan PLAI BMD.';
        $this->data['dir_view'] = 'Guest.Main.';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ref = $this->data;

        return view($this->data['dir_view'].'index', compact('ref'));
    }
}
