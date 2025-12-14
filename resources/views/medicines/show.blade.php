@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <!-- Sahifa sarlavhasi va Orqaga qaytish tugmasi -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- $medicine o'zgaruvchisi Controller orqali keladi -->
            <h2 class="text-primary">💊 "{{ $medicine->name }}" dorisi haqida batafsil ma'lumot</h2>
            <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Ro'yxatga qaytish
            </a>
        </div>
        
        <!-- Muvaffaqiyatli Xabarlar (masalan, tahrirlashdan keyin) -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Ma'lumotlar Card ko'rinishida asosiy qism -->
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <div class="row">
                    <!-- Rasm bloki (Chap taraf) -->
                    <div class="col-md-4 text-center border-end">
                        <h4 class="card-title mb-3">Dori rasmi</h4>
                        @if ($medicine->image)
                            <!-- Haqiqiy rasm, agar mavjud bo'lsa. 'storage' diskidan yuklaydi. -->
                            <img src="{{ asset('storage/' . $medicine->image) }}" 
                                 alt="{{ $medicine->name }} rasmi" 
                                 class="img-fluid rounded shadow-sm" 
                                 style="max-height: 250px; object-fit: cover;">
                        @else
                            <!-- Rasm mavjud bo'lmasa, o'rniga joy (placeholder) ko'rsatiladi -->
                            <div class="p-5 bg-light border rounded text-muted d-flex flex-column align-items-center justify-content-center" style="height: 250px;">
                                <i class="fas fa-pills fa-4x mb-3"></i>
                                <p class="mb-0">Rasm yuklanmagan</p>
                            </div>
                        @endif
                        
                        <!-- Harakatlar tugmalari: Tahrirlash va O'chirish -->
                        <div class="mt-4">
                            <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-primary btn-sm me-2 shadow-sm">
                                <i class="fas fa-edit"></i> Tahrirlash
                            </a>
                            
                            <!-- O'chirish tugmasi (Tasdiqlash modalini chaqiradi) -->
                            <button type="button" 
                                    class="btn btn-danger btn-sm delete-btn shadow-sm" 
                                    data-id="{{ $medicine->id }}" 
                                    data-name="{{ $medicine->name }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteConfirmationModal">
                                <i class="fas fa-trash-alt"></i> O'chirish
                            </button>
                        </div>
                    </div>

                    <!-- Detallar bloki (O'ng taraf) -->
                    <div class="col-md-8 ps-md-4">
                        <h3 class="card-title mb-4 border-bottom pb-2">{{ $medicine->name }}</h3>
                        
                        <!-- Ma'lumotlar ro'yxati (Definition List) -->
                        <dl class="row mb-0">
                            <!-- ID -->
                            <dt class="col-sm-4 fw-bold text-muted">ID:</dt>
                            <dd class="col-sm-8">{{ $medicine->id }}</dd>

                            <!-- Ishlab chiqaruvchi -->
                            <dt class="col-sm-4 fw-bold text-muted">Ishlab chiqaruvchi:</dt>
                            <dd class="col-sm-8">{{ $medicine->manufacturer ?: '—' }}</dd>

                            <!-- Dori shakli -->
                            <dt class="col-sm-4 fw-bold text-muted">Dori shakli:</dt>
                            <dd class="col-sm-8">{{ $medicine->form_type }}</dd>

                            <!-- Narxi -->
                            <dt class="col-sm-4 fw-bold text-muted">Narxi (UZS):</dt>
                            <dd class="col-sm-8 text-success fw-bold">{{ number_format($medicine->price, 0, ',', ' ') }} UZS</dd>

                            <!-- Yaroqlilik sanasi -->
                            <dt class="col-sm-4 fw-bold text-muted">Yaroqlilik sanasi:</dt>
                            <!-- Carbon kutubxonasi yordamida sanani formatlaymiz -->
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($medicine->expiration_date)->format('Y-m-d') }}</dd>
                            
                            <!-- Qo'shilgan sana -->
                            <dt class="col-sm-4 fw-bold text-muted">Qo'shilgan sana:</dt>
                            <dd class="col-sm-8">{{ $medicine->created_at->format('Y-m-d H:i') }}</dd>
                            
                            <!-- Yangilangan sana -->
                            <dt class="col-sm-4 fw-bold text-muted">So'nggi yangilanish:</dt>
                            <dd class="col-sm-8">{{ $medicine->updated_at->format('Y-m-d H:i') }}</dd>
                        </dl>

                        <hr>
                        
                        <!-- Tavsifning to'liq matni -->
                        <h4 class="mt-4 mb-2">Tavsif</h4>
                        <p class="text-secondary">{{ $medicine->description ?: 'Tavsif mavjud emas.' }}</p>

                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- O'chirishni Tasdiqlash Modali (Bootstrap Modal) -->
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
    // Modal ochilganda O'chirish Formasini avtomatik to'ldirish uchun JavaScript
    const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');
    if (deleteConfirmationModal) {
        deleteConfirmationModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget; // Modalni ochgan tugma
            const medicineId = button.getAttribute('data-id');
            const medicineName = button.getAttribute('data-name');
            
            const medicineNamePlaceholder = deleteConfirmationModal.querySelector('#medicineNamePlaceholder');
            const deleteForm = deleteConfirmationModal.querySelector('#deleteForm');
            
            // Modal ichidagi nomni o'rnatish
            medicineNamePlaceholder.textContent = medicineName;
            
            // Formaning action URL manzilini o'rnatish (masalan: /medicines/1)
            // Bu URL delete action'ni chaqiradi
            deleteForm.action = `/medicines/${medicineId}`;
        });
    }
</script>
@endpush