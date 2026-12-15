<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    use BelongsToSchool;

    public $timestamps = false;
    protected $guarded = [];
    protected function casts(): array { return ['absence_date' => 'date']; }

    public function student() { return $this->belongsTo(Student::class); }
    public function lesson()  { return $this->belongsTo(Lesson::class); }
}