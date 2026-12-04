<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tblapplication extends Model
{
        protected $table = 'tblapplications';
        protected $primaryKey = 'id_apps';
        protected $fillable = ['nameapps', 'satatus', 'URL'];
        public $timestamps = false;

}
