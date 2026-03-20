<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'email',
        'password' , 'avatar', 'bio', 'phone'
    ];
    protected $casts = ['email_verified_at' => 'datetime', 
                        'password' => 'hashed'];
    protected $hidden = ['password', 'remember_token'];
    

    public function getFullnameAttribute(){
        return $this->first_name . '' . $this->last_name;
    }

    public function getInitialsAttribute(){
        return strtoupper(
            substr('first_name', 0, 1) . 
            substr('last_name', 0, 1)
        );
    }
    

    public function goals(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(Goal::class);
    }
    public function savingsLogs(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(SavingsLog::class);
    }
    public function activityLogs(){
        return $this->hasMany(ActivityLog::class);
    }
    
    public function isProfileComplete(): bool
    {
        return !is_null($this->bio) && !is_null($this->phone);
    }

}
