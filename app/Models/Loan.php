<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Loan extends Model { protected $fillable=['user_id','book_id','status','borrowed_at','due_at','returned_at','note']; protected $casts=['borrowed_at'=>'date','due_at'=>'date','returned_at'=>'date']; public function user(): BelongsTo { return $this->belongsTo(User::class); } public function book(): BelongsTo { return $this->belongsTo(Book::class); } }
