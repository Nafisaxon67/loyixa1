<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Bu yerda sizning ilovangiz uchun veb marshrutlar ro'yxati ro'yxatga olinadi. 
| 'web' middleware guruhi orqali yuklanadi.
|
*/

// 1. Bosh sahifa (Root URL: /) so'rovini 'medicines.index' sahifasiga yo'naltirish.
Route::get('/', function () {
    // Agar medicines.index marshruti mavjud bo'lsa, uni ishga tushiradi
    return redirect()->route('medicines.index');
});

// 2. MedicineController uchun to'liq RESTful resurs marshrutlari to'plamini yaratish.
// Bu to'g'ri URL segmenti "medicines" bilan ishlaydi, masalan: /medicines, /medicines/create, /medicines/1, va hokazo.
// Agar bu marshrut yozilmasa, "404 Not Found" xatosi chiqadi.
Route::resource('medicines', MedicineController::class);