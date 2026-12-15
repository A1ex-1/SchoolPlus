<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use BelongsToSchool;

    public $timestamps = false;
    protected $guarded = [];

    public function user()        { return $this->belongsTo(User::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function grades()      { return $this->hasMany(Grade::class); }
    public function absences()    { return $this->hasMany(Absence::class); }
    public function fullName(): string { return $this->first_name.' '.$this->last_name; }
}