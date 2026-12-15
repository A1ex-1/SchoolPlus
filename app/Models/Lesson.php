<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use BelongsToSchool;

    public $timestamps = false;
    protected $guarded = [];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function subject()     { return $this->belongsTo(Subject::class); }
    public function teacher()     { return $this->belongsTo(Teacher::class); }
}