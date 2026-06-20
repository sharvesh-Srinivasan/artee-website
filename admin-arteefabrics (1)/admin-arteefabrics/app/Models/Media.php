<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $guarded = [];

    // Optional: Polymorphic relation
    public function mediable()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute()
    {
        $customProperties = json_decode($this->custom_properties, true);
        return $customProperties['cdn_url'] ?? null;
    }

    

}