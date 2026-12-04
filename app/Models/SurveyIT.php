<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyIT extends Model
{
  //  use HasFactory;
  protected $table = 'surveyscs';
  protected $primaryKey = 'id';
  protected $fillable = ['departmentid','years', 'rating', 'rating1', 'rating2', 'rating3', 'rating4', 'comment','id_apps','username','status1','typepeple'];
  public $incrementing = true;
  public $timestamps = true;
}
