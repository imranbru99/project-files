<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectFile extends Model
{
    protected $table = 'project_files';

    protected $fillable = ['project', 'file_name', 'version', 'uploader'];

    protected $casts = [];
}
