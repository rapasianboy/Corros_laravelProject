<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LostItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'description',
        'date_found',
        'location_found',
        'status',
        'found_by',
        'claimant_name',
        'claimant_contact',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }
}