<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model {
    protected $fillable = ['name'];
    public $timestamps = false;
    public function students() { return $this->hasMany(Student::class); }
}

