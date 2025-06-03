<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    //

    public function index()
    {
        $user = Auth::user();
        return view('home.dashboard', compact('user'));
    }


    public function searchResult(Request $request)
    {
        $query = $request->input('query');

        return view('home.search', [
            'query' => $query
        ]);
    }

    public function courseDetail(Request $request)
    {
        $query = $request->input('query');
        $user = Auth::user();
        $course = Course::with('courseDetail', 'category')->where('id', 1)->first();

        return view('home.course_detail', compact('user', 'course'));
    }

    public function shoppingCart()
    {
        $user = Auth::user();
        $course = Course::with('courseDetail', 'category')->where('id', 1)->first();


        return view('home.shopping_cart', compact('user', 'course'));
    }

    public function checkout()
    {
        $user = Auth::user();

        return view('home.checkout', compact('user'));
    }

    public function buyedCourse()
    {
        $user = Auth::user();

        return view('home.buyed_course', compact('user'));
    }
}
