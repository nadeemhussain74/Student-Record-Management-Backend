<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class studentModel extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_name'
    ];
}
