<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.index');
    }

    public function typesTools()
    {
        return view('pages.typesTools');
    }

    public function survey()
    {
        return view('pages.survey');
    }
}
