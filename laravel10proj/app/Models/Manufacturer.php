<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Motorcycle;

class Manufacturer extends Model
{
    use HasFactory;

    protected $fillable = ['name','slug','description','logo_path'];

    public function motorcycles(): HasMany
    {
        return $this->hasMany(Motorcycle::class);
    }

}
