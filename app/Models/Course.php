<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [
        'id'
    ];

    public function category()
    {
        return $this->hasOne(Category::class, 'category_id', 'id');
    }

    public function courseDetail()
    {
        return $this->hasMany(CourseDetail::class);
    }
}
