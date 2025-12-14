@extends('layouts.app')

@section('content')

    <div class="container p-4">
        <!-- Sarlavha -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">💊 "{{ $medicine->name }}" dorisini tahrirlash</h2>
            <a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-outline-secondary">
                <i class="fas fa-eye"></i> Ma'lumotga qaytish
            </a>
        </div>

        <!-- Session Error xabari -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Validatsiya xatoliklari bloki -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <strong class="font-bold">Diqqat!</strong> Iltimos, kiritilgan ma'lumotlarni tekshiring:
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- FORM (UPDATE: method PUT va enctype qo'shildi) -->
        <form action="{{ route('medicines.update', $medicine->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow-lg border" 
        enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- T7: Laravel PUT/PATCH metodini simulyatsiya qilish --}}
            
            <div class="row">
                <!-- Nomi -->
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-bold">Nomi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                           value="{{ old('name', $medicine->name) }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Ishlab chiqaruvchi -->
                <div class="col-md-6 mb-3">
                    <label for="manufacturer" class="form-label fw-bold">Ishlab chiqaruvchi</label>
                    <input type="text" class="form-control" id="manufacturer" name="manufacturer" 
                           value="{{ old('manufacturer', $medicine->manufacturer) }}">
                </div>
            </div>

            <div class="row">
                <!-- Narxi -->
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-bold">Narxi (UZS) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" 
                           value="{{ old('price', $medicine->price) }}" required>
                    @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Dori shakli (form_type) -->
                <div class="col-md-6 mb-3">
                    <label for="form_type" class="form-label fw-bold">Dori shakli <span class="text-danger">*</span></label>
                    <select class="form-select @error('form_type') is-invalid @enderror" id="form_type" name="form_type" required>
                        <option value="">Shaklni tanlang</option>
                        @php
                            $forms = ['Tabletka', 'Kapsula', 'Suyuqlik', 'Sprey'];
                            $current_form = old('form_type', $medicine->form_type);
                        @endphp
                        @foreach ($forms as $form)
                            <option value="{{ $form }}" {{ $current_form == $form ? 'selected' : '' }}>{{ $form }}</option>
                        @endforeach
                    </select>
                    @error('form_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <!-- Yaroqlilik sanasi -->
                <div class="col-md-6 mb-3">
                    <label for="expiration_date" class="form-label fw-bold">Yaroqlilik sanasi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('expiration_date') is-invalid @enderror" id="expiration_date" name="expiration_date" 
                           value="{{ old('expiration_date', $medicine->expiration_date ? \Carbon\Carbon::parse($medicine->expiration_date)->format('Y-m-d') : '') }}" required>
                    @error('expiration_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Rasm yuklash maydoni -->
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label fw-bold">Dori rasmi (O'zgartirish)</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($medicine->image)
                        <small class="form-text text-muted mt-1 d-block">Joriy rasm: <a href="{{ asset('storage/' . $medicine->image) }}" target="_blank">Ko'rish</a></small>
                    @else
                        <small class="form-text text-muted mt-1 d-block">Joriy rasm yo'q.</small>
                    @endif
                </div>
            </div>

            <!-- Tavsif -->
            <div class="mb-4">
                <label for="description" class="form-label fw-bold">Tavsif</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $medicine->description) }}</textarea>
            </div>

            <!-- Tugmalar -->
            <button type="submit" class="btn btn-primary shadow-sm me-2">
                <i class="fas fa-sync-alt"></i> Yangilash
            </button>
            <a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-times-circle"></i> Bekor qilish
            </a>

        </form>

    </div>
@endsection