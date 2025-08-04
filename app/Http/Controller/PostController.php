<?php

namespace App\Http\Controller;

use App\RMVC\View\View;

class PostController
{
    public function index()
    {
        return View::view('posts.index');
    }
    public function show($post)
    {
        return View::view('posts.show', compact('post'));
    }

    public function store()
    {
        var_dump('11111111111111');
        die();
    }
}