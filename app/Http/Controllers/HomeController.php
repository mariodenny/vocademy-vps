<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    //

    public function index()
    {
        $user = Auth::user()->load('profile.role'); // eager load profile dan role
        // dd($user);
        return view('home.dashboard', compact('user'));
    }


    public function searchResult(Request $request)
    {
        $query = $request->input('query');

        // For now, just pass the search query to the view
        return view('home.search', [
            'query' => $query
        ]);
    }

    public function courseDetail(Request $request)
    {
        $query = $request->input('query');

        return view('home.course_detail');
    }

    public function shoppingCart()
    {
        return view('home.shopping_cart');
    }

    public function checkout()
    {
        return view('home.checkout');
    }

    public function buyedCourse()
    {
        return view('home.buyed_course');
    }
}
