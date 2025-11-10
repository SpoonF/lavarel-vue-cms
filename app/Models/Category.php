<?php

namespace App\Models;

use App\Policies\Admin\CategoryPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(CategoryPolicy::class)]
class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $guarded = [];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }
}
