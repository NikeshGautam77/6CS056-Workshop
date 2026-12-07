<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Course extends Model { protected $fillable=['name','code','description','duration_weeks','fee']; protected function casts(): array { return ['fee'=>'decimal:2']; } }
