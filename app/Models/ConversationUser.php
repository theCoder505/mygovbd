<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConversationUser extends Model
{
    use HasFactory;

    protected $fillable=['user_id'];

    public function sender():HasMany{
        return $this->hasMany(Conversation::class,'sender_id', 'user_id')->where('read_status',null);
}
}
