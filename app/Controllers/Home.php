<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Halaman awal tetap publik; dashboard staf hanya dibuka lewat route berfilter.
        return redirect()->to(site_url('customer'));
    }
}
