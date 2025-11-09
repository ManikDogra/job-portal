<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $fillable = [
        'job_id',
        'user_id',
        'resume_path',
        'cover_letter',
        'status',
    ];

    // Relationship: An application belongs to a job
    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    // Relationship: An application belongs to a user (applicant)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
