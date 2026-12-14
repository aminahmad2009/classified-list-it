<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingPhoto extends Model
{
    protected $fillable = ['listing_id', 'url', 'thumb_url', 'sort_order', 'is_cover'];

    protected $casts = ['sort_order' => 'integer', 'is_cover' => 'boolean'];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }
}
