<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
    
    // Ma'lumotlarni ommaviy tarzda (Mass Assignment) saqlashga ruxsat berish
    protected $fillable = [
        'name',
        'manufacturer',
        'price',
        'expiration_date',
        'description',
        'form_type', 
        'image', 
        // Agar rasm yuklashni rejalashtirayotgan bo'lsangiz, bu shart!
    ];

    // ... (boshqa relatsiyalar va metodlar shu yerda qoladi)
}   