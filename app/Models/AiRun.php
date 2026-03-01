<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AiRun extends Model
{
    protected $fillable = [
        'team_id',
        'user_id',
        'ticket_id',
        'feature_key',
        'status',
        'provider',
        'model',
        'input_hash',
        'started_at',
        'finished_at',
        'error_message',
        'output_text',
        'invocation_id',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function usage() : HasOne {
        return $this->hasOne(AiUsage::class);
    }

    public function ticket(): BelongsTo {
        return $this->belongsTo(Ticket::class);
    }
}
