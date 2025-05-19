<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function index()
    {
        return view('home/dashboard');
    }

    public function searchResult(Request $request)
    {
        $query = $request->input('query');

        // For now, just pass the search query to the view
        return view('home/search', [
            'query' => $query
        ]);
    }

    public function courseDetail(Request $request)
    {
        $query = $request->input('query');

        return view('home/course_detail');
    }
}
