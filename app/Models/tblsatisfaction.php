<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tblsatisfaction extends Model
{
    use HasFactory;
    protected $fillable=[
        'years',
        'score',
        'comment',
        'id_apps',
        'username',
        'status'
    ];
}
