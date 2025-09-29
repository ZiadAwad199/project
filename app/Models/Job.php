<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id', 'title', 'description', 'requirements',
        'salary', 'location', 'type', 'deadline',
        'company_name', 'company_logo', 'approved'
    ];

    // 🔹 علاقات
    public function employer() {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function applications() {
        return $this->hasMany(Application::class);
    }

    public function categories() {
        return $this->belongsToMany(Category::class);
    }

    public function skills() {
        return $this->belongsToMany(Skill::class, 'job_skill');
    }
}
