<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';

    protected $primaryKey = 'category_id';

    protected $keyType = 'string';

    public $incrementing = false;

    use HasFactory;

    protected $fillable = [
        'category_id',
        'nama_category',
    ];
}
