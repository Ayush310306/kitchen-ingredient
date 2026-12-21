<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IngredientUsage;
use App\Models\Chef;
use App\Models\Ingredient;

class Ingredient extends Model

{
    protected $fillable = ['name'];
    
    public function ingredientUsages()
    {
        return $this->hasMany(IngredientUsage::class);
    }
}
