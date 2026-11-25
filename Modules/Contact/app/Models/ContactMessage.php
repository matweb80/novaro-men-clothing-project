<?php

namespace Modules\Contact\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
        'reply',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
