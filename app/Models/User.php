<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // 🔹 علاقات
    public function jobs() {
        return $this->hasMany(Job::class, 'employer_id');
    }

    public function applications() {
        return $this->hasMany(Application::class, 'candidate_id');
    }

    // 🔹 Helpers
    public function isAdmin() {
        return $this->role === 'admin';
    }
    public function isEmployer() {
        return $this->role === 'employer';
    }
    public function isCandidate() {
        return $this->role === 'candidate';
    }
}
