<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseDetail;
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
        $user = Auth::user()->load('profile.role');
        $coursesWithDetails = Course::with('courseDetail', 'category')->get();
        // dd($coursesWithDetails);

        return view('profile.course.index', compact('user', 'coursesWithDetails'));
    }

    public function courseDetailView($id)
    {
        $user = Auth::user()->load('profile.role');
        $courseDetail = CourseDetail::query()->with('course')->where('id', $id)->first();

        return view('profile.course.detail', compact('user', 'courseDetail'));
    }

    public function courseEdit($id)
    {
        $user = Auth::user()->load('profile.role');
        $courseDetail = Course::query()->where('id', $id)->first();

        return view('profile.course.edit', compact('user', 'courseDetail'));
    }

    public function courseDelete($id)
    {
        $data = Course::query()->where('id', $id)->first();
        $data->delete();
        return redirect()->back()->with('success', 'Course berhasil dihapus');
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
        $user = Auth::user();

        return view('profile.about.index');
    }
}
