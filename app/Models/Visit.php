<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = ['link_id', 'ip_address', 'visited_at'];

    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
