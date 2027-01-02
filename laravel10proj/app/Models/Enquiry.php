<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Motorcycle;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = ['motorcycle_id','customer_name','email','phone','message','status'];

    public const STATUSES = ['Pending','Contacted','Closed'];

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
