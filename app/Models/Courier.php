<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; // ✅ IMPORT YEH HO NA CHAHIYE

class Courier extends Model
{
    use HasFactory, Notifiable; // ✅ NOTIFIABLE TRAIT YAHAN HO NA CHAHIYE
    
    protected $table = 'courier';
    
    protected $fillable = [
        'sendername',
        'senderemail',
        'receivername',
        'receiveremail',
        'phoneno',
        'address',
        'status',
        'rider_id'
    ];
    
    public function rider()
    {
        return $this->belongsTo(User::class, 'rider_id');
    }
    
    public function routeNotificationForMail($notification)
    {
        return $this->receiveremail;
    }
}