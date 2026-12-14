<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function user()    { return $this->belongsTo(User::class); }
    public function lessons() { return $this->hasMany(Lesson::class); }
    public function fullName(): string { return $this->first_name.' '.$this->last_name; }
}