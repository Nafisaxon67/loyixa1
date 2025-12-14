<?php use Illuminate\Support\Facades\Storage; ?>

@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        
        {{-- Sarlavha va Yangi qo'shish tugmasi --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">📋 Dorilar ro'yxati</h2>
            <a href="{{ route('medicines.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus-circle"></i> Yangi dori qo'shish
            </a>
        </div>
        
        {{-- Qidiruv maydoni --}}
        <div class="mb-4">
            <form action="{{ route('medicines.index') }}" method="GET">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Dorining nomi, shakli yoki narxi bo'yicha qidiruv..." 
                           value="{{ request('search') }}">
                    
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Qidirish
                    </button>
                    
                    @if (request()->has('search') && request('search') != '')
                        <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">
                            Tozalash
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        {{-- Session xabarlari --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($medicines->count())
            {{-- 🔥 Dorilar kartochkalari (Grid) --}}
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                
                @foreach ($medicines as $medicine)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 position-relative">
                            
                            {{-- Rasm qismi --}}
                            <div class="text-center p-3" style="height: 150px; background-color: #f8f9fa;">
                                @if ($medicine->image_path)
                                    {{-- 🔥 Rasm manzilini Storage::url() yordamida chiqarish --}}
                                    <img src="{{ Storage::url($medicine->image_path) }}" 
                                         class="card-img-top mx-auto" 
                                         alt="{{ $medicine->name }}" 
                                         style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                @else
                                    <i class="fas fa-box-open fa-5x text-muted mt-3"></i>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column">
                                {{-- Nomi --}}
                                <h5 class="card-title fw-bold text-truncate" title="{{ $medicine->name }}">{{ $medicine->name }}</h5>
                                
                                {{-- Shakli --}}
                                <p class="card-text text-muted mb-1 small">
                                    <i class="fas fa-pills me-1"></i> {{ $medicine->form_type }}
                                </p>
                                
                                {{-- Narxi --}}
                                <h4 class="text-success my-2">
                                    UZS {{ number_format($medicine->price, 0, ',', ' ') }}
                                </h4>
                                
                                {{-- Yaroqlilik --}}
                                <p class="card-text small text-danger">
                                    <i class="fas fa-calendar-times me-1"></i> Yaroqlilik: {{ \Carbon\Carbon::parse($medicine->expiration_date)->format('Y-m-d') }}
                                </p>
                                
                                <div class="mt-auto d-grid gap-2">
                                    {{-- Harakatlar tugmalari --}}
                                    <a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i> Batafsil
                                    </a>
                                    <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-edit me-1"></i> Tahrirlash
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm delete-btn" 
                                            data-id="{{ $medicine->id }}" 
                                            data-name="{{ $medicine->name }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteConfirmationModal">
                                        <i class="fas fa-trash-alt me-1"></i> O'chirish
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- Sahifalash --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $medicines->links() }}
            </div>
        @else
            {{-- Ro'yxat bo'sh bo'lsa --}}
            <div class="alert alert-warning text-center shadow-sm mt-4">
                <p class="mb-0 fs-5">Hozircha dorilar ro'yxati bo'sh yoki qidiruvingiz natija bermadi.</p>
                <p>Yangi dori qo'shish uchun yuqoridagi "Yangi dori qo'shish" tugmasini bosing.</p>
            </div>
        @endif
        
    </div>
    
    {{-- O'chirishni tasdiqlash Modali --}}
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteConfirmationModalLabel"><i class="fas fa-trash-alt text-danger"></i> O'chirishni tasdiqlash</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Haqiqatdan ham <strong><span id="medicineNamePlaceholder" class="fw-bold text-danger"></span></strong> dorisini o'chirmoqchimisiz? Bu amalni qaytarib bo'lmaydi.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Ha, o'chirilsin</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    
@endsection

@push('scripts')
<script>
    const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');
    if (deleteConfirmationModal) {
        deleteConfirmationModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const medicineId = button.getAttribute('data-id');
            const medicineName = button.getAttribute('data-name');
            
            const medicineNamePlaceholder = deleteConfirmationModal.querySelector('#medicineNamePlaceholder');
            const deleteForm = deleteConfirmationModal.querySelector('#deleteForm');
            
            medicineNamePlaceholder.textContent = medicineName;
            
            // 🔥 DELETE uchun to'g'ri URL manzilini o'rnatish
            // (Bu yerda API URL yoki Route ni ishlatishingiz mumkin. Hozircha oddiy /medicines/{id} ishlatiladi)
            deleteForm.action = `/medicines/${medicineId}`;
        });
    }
</script>
@endpush