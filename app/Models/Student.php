<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model {
    protected $fillable = ['name','course_id'];
    public $timestamps = false;
    public function course() { return $this->belongsTo(Course::class); }
}
