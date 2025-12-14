@extends('layouts.app')
@section('content')
    <div class="container p-4">
        {{-- ... (Sarlavha, qidiruv paneli va boshqalar bu yerda bo'ladi) ... --}}

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @forelse ($medicines as $medicine)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 position-relative">
                        
                        {{-- 🔥 Rasm ko'rsatish bloki 🔥 --}}
                        <div class="text-center p-3" style="height: 150px; background-color: #f8f9fa;">
                            @if ($medicine->image)  {{-- ✅ TO'G'RILANDI: image_path o'rniga image --}}
                                {{-- Storage::url yordamida rasm manzilini chaqiramiz --}}
                                <img src="{{ Storage::url($medicine->image) }}" {{-- ✅ TO'G'RILANDI: image_path o'rniga image --}}
                                     class="img-fluid" 
                                     alt="{{ $medicine->name }}" 
                                     style="max-height: 100%; max-width: 100%; object-fit: contain;">
                            @else
                                <i class="fas fa-box-open fa-5x text-muted mt-3"></i>
                            @endif
                        </div>
                        {{-- 🔥 Rasm ko'rsatish bloki tugadi 🔥 --}}

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-truncate" title="{{ $medicine->name }}">{{ $medicine->name }}</h5>
                            <p class="card-text text-muted mb-1 small">
                                <i class="fas fa-pills me-1"></i> {{ $medicine->form_type }}
                            </p>
                            <h4 class="text-success my-2">UZS {{ number_format($medicine->price, 0, ',', ' ') }}</h4>

                            <p class="card-text small text-danger">
                                <i class="fas fa-calendar-times me-1"></i> Yaroqlilik: {{ \Carbon\Carbon::parse($medicine->expiration_date)->format('Y-m-d') }}
                            </p>

                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('medicines.show', $medicine->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> Batafsil
                                </a>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-outline-secondary btn-sm flex-grow-1 me-1">
                                        <i class="fas fa-edit"></i> Tahrirlash
                                    </a>
                                    <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="O'chirish"
                                            onclick="return confirm('{{ $medicine->name }} nomli dorini ro\'yxatdan o\'chirishni tasdiqlaysizmi?');">
                                            <i class="fas fa-trash"></i> O'chirish
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Ro'yxatda hozircha dorilar mavjud emas.</p>
                </div>
            @endforelse
        </div>
        
        {{-- Sahifalash --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $medicines->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection