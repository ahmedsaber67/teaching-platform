<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    public const KIND_FREE_CLASS = 'free-class';
    public const KIND_CONTACT = 'contact';

    protected $fillable = [
        'kind',
        'name',
        'phone',
        'track',
        'grade',
        'message',
        'status',
    ];

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }
}
