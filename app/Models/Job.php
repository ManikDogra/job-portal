<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_postings';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'company',
        'location',
        'salary_range',
        'job_type',
        'status',
    ];

    // Relationship: A job belongs to a user (employer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: A job has many applications
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
