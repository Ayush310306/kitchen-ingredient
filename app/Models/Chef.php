<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\IngredientUsage;
use App\Models\Ingredient;
class chef extends Model

{
    public function ingredientUsages()
    {
        return $this->hasMany(IngredientUsage::class);
    }
    //
}
