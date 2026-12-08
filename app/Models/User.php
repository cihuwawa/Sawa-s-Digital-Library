<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable { use HasFactory, Notifiable; protected $fillable=['name','username','email','password','role','status','phone','member_code']; protected $hidden=['password','remember_token']; protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed']; } public function loans(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Loan::class); } }
