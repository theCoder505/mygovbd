<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Order;
use App\Models\Conversation;
use Laravel\Sanctum\HasApiTokens;
use App\Models\PaymentTransaction;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function sender():HasMany{
            return $this->hasMany(Conversation::class, 'sender_id')->where('read_status',null);
    }

    
    public function receiver():HasMany{
        return $this->hasMany(Conversation::class, 'receiver_id')->where('read_status',null);
    }
   
    public function paymentTransaction():HasMany{
        return $this->hasMany(PaymentTransaction::class);
    }

    public function orderTransaction():HasMany{
        return $this->hasMany(Order::class);
    }
}
