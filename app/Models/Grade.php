<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use BelongsToSchool;

    public $timestamps = false;
    protected $guarded = [];
    protected function casts(): array { return ['graded_on' => 'date']; }

    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
}