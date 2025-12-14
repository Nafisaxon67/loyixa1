<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class MedicineController extends Controller
{
    public function index(Request $request) 
    {
        $search = $request->input('search');
        $query = Medicine::query();

        // Qidiruv mantig'i
        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('form_type', 'LIKE', "%{$search}%")
                    ->orWhere('price', 'LIKE', "%{$search}%");
        }

        $medicines = $query->paginate(10);
        $medicines->appends(['search' => $search]);

        return view('medicines.index', compact('medicines'));
    }
    
    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        // VALIDATSIYA: Rasm majburiy ekanligini hisobga olamiz
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:medicines,name',
            'manufacturer' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'form_type' => 'required|string|in:Tabletka,Kapsula,Suyuqlik,Sprey',
            'description' => 'nullable|string',
            'expiration_date' => 'required|date|after:today',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        try {
            $imagePath = null;
            
            if ($request->hasFile('image')) {
                // Rasm 'storage/app/public/images/medicines' ga saqlanadi.
                $imagePath = $request->file('image')->store('images/medicines', 'public'); 
            }
            
            // Ma'lumotlar bazasiga yozish
            Medicine::create(array_merge($validatedData, [
                'image' => $imagePath, // ✅ To'g'rilandi: 'image' ustuniga saqlaymiz
            ]));

            return redirect()->route('medicines.index')
                ->with('success', 'Dori muvaffaqiyatli qo‘shildi!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();

        } catch (\Exception $e) {
            Log::error("Dori saqlashda xato: " . $e->getMessage());
            return redirect()->back()->with('error', 'Saqlashda kutilmagan xato yuz berdi.')->withInput();
        }
    }

    public function show(Medicine $medicine)
    {
        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validatedData = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('medicines', 'name')->ignore($medicine->id)
            ],
            'manufacturer' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'form_type' => 'required|string|in:Tabletka,Kapsula,Suyuqlik,Sprey',
            'description' => 'nullable|string',
            'expiration_date' => 'required|date|after:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);
        
        $imagePath = $medicine->image; // ✅ To'g'rilandi: image ustunidan qiymat olamiz

        // Agar yangi rasm yuklangan bo'lsa
        if ($request->hasFile('image')) {
            // Eski rasmni o'chirish
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }
            
            // Yangi rasmni saqlash
            $imagePath = $request->file('image')->store('images/medicines', 'public');
        }

        // Ma'lumotlarni yangilash
        $medicine->update(array_merge($validatedData, [
            'image' => $imagePath, // ✅ To'g'rilandi: 'image' ustuniga saqlaymiz
        ]));


        return redirect()->route('medicines.index')
            ->with('success', 'Dori tahrirlandi!');
    }

    public function destroy(Medicine $medicine)
    {
        // 🔥 Rasmni Storage dan o'chirish
        if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
            Storage::disk('public')->delete($medicine->image);
        }
        
        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Dori o‘chirildi.');
    }

    public function destroyAjax(Medicine $medicine)
    {
        try {
            // 🔥 Rasmni Storage dan o'chirish
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) { // ✅ To'g'rilandi: $medicine->image qilib tekshiramiz
                Storage::disk('public')->delete($medicine->image);
            }
            
            $medicine->delete();
            return response()->json(['message' => 'Dori o‘chirildi'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Xato yuz berdi'], 500);
        }
    }
}