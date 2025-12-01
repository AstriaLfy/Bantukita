<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blockchain extends Model
{
    protected $table = 'blockchain';
    
    protected $fillable = [
        'block_number',
        'previous_hash',
        'hash',
        'data',
        'timestamp',
        'nonce'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];
}