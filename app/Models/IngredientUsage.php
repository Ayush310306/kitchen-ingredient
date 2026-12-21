<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Chef;
use App\Models\Ingredient;

class IngredientUsage extends Model
{
    protected $fillable = [
    'chef_id',
    'chef_name',
    'ingredient_id',
    'ingredient_name',
    'quantity',
    'unit'
];
    public function chef()
    {
        return $this->belongsTo(Chef::class);
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
