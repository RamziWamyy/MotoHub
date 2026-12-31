<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Manufacturer;
use App\Models\Category;
use App\Models\MotorcycleImage;
use App\Models\LicenceCategory;
use App\Models\Enquiry;
use App\Models\TestRideBooking;



class Motorcycle extends Model
{
    use HasFactory;

    protected $fillable = ['manufacturer_id','category_id','name','slug','description','model_year','price','engine_cc',
        'power_kw','weight_kg','stock_quantity','is_featured','is_active'];

    protected $casts = [
        'price' => 'decimal:2',
        'power_kw' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];


    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(MotorcycleImage::class)->orderBy('sort_order');
    }

    public function licenceCategories(): BelongsToMany
    {
        return $this->belongsToMany(LicenceCategory::class,'licence_category_motorcycle');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function testRideBookings(): HasMany
    {
        return $this->hasMany(TestRideBooking::class);
    }
}
