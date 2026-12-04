<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// class SurveySC extends Model
// {
//     use HasFactory;
//     protected $fillable = ['years', 'rating', 'comment','id_apps','username','status1'];
// }

class SurveySC extends Model
{
    protected $table = 'surveyscs';
    protected $primaryKey = 'id';
    protected $fillable = ['years', 'rating', 'comment','id_apps','username','status1','typepeple'];
    public $incrementing = true;
    public $timestamps = true;
}