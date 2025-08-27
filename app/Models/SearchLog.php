<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SearchLog extends Model
{
    use HasUuids;

    protected $table = 'search_logs';

    protected $fillable = [
        'keyword',
        'ip_address',
        'user_agent',
        'result_count',
        'has_results',
    ];

    protected $casts = [
        'result_count' => 'integer',
        'has_results' => 'boolean',
        'created_at' => 'datetime',
    ];

    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'string';

    // Disable updated_at since we only have created_at
    const UPDATED_AT = null;
}
