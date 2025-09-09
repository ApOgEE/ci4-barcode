<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function barcode(): string
    {
        helper('barcode');
        $b64 = generate_barcode('APOGEE20250909', true, true);
        return view('show_barcode',['barcode_b64' => $b64]);
    }
}
