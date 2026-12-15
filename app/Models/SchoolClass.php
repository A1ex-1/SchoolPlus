<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use BelongsToSchool;

    protected $table = 'classes';
    public $timestamps = false;
    protected $guarded = [];

    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function lessons()  { return $this->hasMany(Lesson::class, 'class_id'); }
}