<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Motorcycle;



class LicenceCategory extends Model
{
    use HasFactory;

    protected $fillable = ['code','name','description'];

    public function motorcycles(): BelongsToMany
    {
        return $this->belongsToMany(Motorcycle::class,'licence_category_motorcycle');
    }
}
