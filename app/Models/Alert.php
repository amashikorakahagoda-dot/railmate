<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    // ඔබේ DB table එකේ නම `alerts` නම් මේක ලියන්න ඕනේ නැහැ (Laravel විසින් auto detect කරයි).
    // නමුත් ඔබේ table එකේ නම වෙනස් නම් මේ line එක එකතු කරන්න:
    // protected $table = 'your_table_name';

    // Mass assignment සඳහා fillable fields ලියන්න (උදාහරණයක් ලෙස):
    protected $fillable = [
        'title',
        'message',
        'type',
        'status', 
    ];
}