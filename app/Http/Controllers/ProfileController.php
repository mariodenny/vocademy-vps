<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //

    public function editView()
    {
        $user = Auth::user()->load('profile.role'); // eager load profile dan role
        
        return view('profile.edit.index', compact('user'));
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

    public function profile()
    {
        $user = Auth::user()->with('profile');
        dd($user);
    }
}
