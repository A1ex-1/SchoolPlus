<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';
    public $timestamps = false;

    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function lessons()  { return $this->hasMany(Lesson::class, 'class_id'); }
}
