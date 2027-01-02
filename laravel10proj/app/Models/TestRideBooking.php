<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Motorcycle;

class TestRideBooking extends Model
{
    use HasFactory;

   protected $fillable = ['motorcycle_id','customer_name','email','phone','requested_at','status'];

   protected $casts = [
        'requested_at' => 'datetime'
    ];

    public const STATUSES = [ 'Pending','Confirmed', 'Completed','Cancelled'];

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
