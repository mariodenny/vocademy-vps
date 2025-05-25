<?php

namespace App\Http\Controllers;

use App\Models\CourseDetail;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function addChapter() {}

    public function editChapter($id)
    {
        $chapter = CourseDetail::query()->where('id', $id)->first();
        return view('profile.course.chapter.edit_chapter', compact('chapter'));
    }

    public function updateChapter(Request $request, $id)
    {
        $chapter = CourseDetail::find($id);
        if ($chapter) {
            $chapter->title = $request->title;
            $chapter->video_url = $request->video_url;
            $chapter->description = $request->description;
            $chapter->save();
        }

        return redirect()->back()->with('success', 'Chapter updated successfully');
    }

    public function deleteChapter($id)
    {
        $chapter = CourseDetail::find($id);
        if ($chapter) {
            $chapter->delete();
        }

        return redirect()->back()->with('success', 'Chapter deleted successfully');
    }

    public function viewChapter($id)
    {
        $chapter = CourseDetail::query()->where('id', $id)->first();
        return view('profile.course.chapter.view_chapter', compact('chapter'));
    }
}
