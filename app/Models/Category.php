<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nama_kategori'];

    public function Book()
    {
        return $this->hasMany(Book::class, 'categories_id');
    }
}
