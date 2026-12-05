<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $chat_id
 * @property string $text
 * @property bool $is_read
 * @property int $old_message_id
 * @property int $receiver_id
 * @property int $messageable_id
 * @property string $messageable_type
 * @property Carbon|null $created_at
 */

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = [
        'chat_id',
        'receiver_id',
        'messageable_id',
        'messageable_type',
        'text',
        'is_read',
        'old_message_id'
    ];

    protected $casts = [
        'is_read' => 'boolean'
    ];

    public function files(): MorphMany
    {
        return $this->morphMany(File::class , 'fileable');
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    public function messageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
