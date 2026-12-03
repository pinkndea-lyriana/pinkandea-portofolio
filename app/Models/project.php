<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'tech_stack',
        'github_link',
        'image',
        'report_file',
    ];
}