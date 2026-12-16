<?php

namespace App\Controllers;

use App\Models\CommunityModel;
use App\Models\EventModel;

/** Halaman depan, bisa dilihat tanpa login. */
class Home extends BaseController
{
    public function index()
    {
        return view('home', [
            'upcoming'    => (new EventModel())->detailed()->where('event_date >=', date('Y-m-d H:i:s'))->orderBy('event_date')->findAll(6),
            'communities' => (new CommunityModel())->orderBy('name')->findAll(8),
        ]);
    }
}
