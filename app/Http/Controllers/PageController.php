<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Artist;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'services'  => Service::where('is_active', true)->take(3)->get(),
            'events'    => Activity::where('is_published', true)->where('starts_at', '>=', now())->take(3)->get(),
            'artists'   => Artist::take(4)->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'services' => Service::where('is_active', true)->get(),
        ]);
    }

    public function events()
    {
        return view('pages.events', [
            'events' => Activity::where('is_published', true)->orderBy('starts_at')->get(),
        ]);
    }

    public function artists()
    {
        return view('pages.artists', [
            'artists' => Artist::all(),
        ]);
    }
}