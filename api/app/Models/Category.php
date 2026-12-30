<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function fetchCategories()
    {
        return self::orderBy('name')->get();
    }

    public static function createCategory(array $data)
    {
        return self::create($data);
    }

    public static function updateCategory(array $data, $id)
    {
        $category = self::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public static function deleteCategory($id)
    {
        return self::findOrFail($id)->delete();
    }
}
