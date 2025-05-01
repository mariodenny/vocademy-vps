<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //

    public function editView()
    {
        return view('profile.edit.index');
    }

    public function courseView()
    {
        return view('profile.course.index');
    }

    public function reviewView()
    {
        return view('profile.review.index');
    }

    public function aboutView()
    {
        return view('profile.about.index');
    }

    public function messageView()
    {
        return view('profile.message.index');
    }
}
