<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function about()
    {
        return view('pages/about');
    }

    public function privacy()
    {
        return view('pages/privacy');
    }
}
