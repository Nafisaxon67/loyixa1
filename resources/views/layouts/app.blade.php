<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    
    <title>DORI ONA Katalog</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        .navbar-brand-custom {
            font-weight: bold;
            font-size: 1.5rem;
            color: #0d6efd !important; /* DORI ONA yozuvi ko'k rangda */
        }
    </style>
</head>
<body>

    {{-- Navigatsiya Paneli (Faqat Brending va Link) --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            {{-- DORI ONA brendi --}}
            <a class="navbar-brand navbar-brand-custom" href="{{ url('/') }}">DORI ONA</a>
            
            {{-- Uch chiziqli tugma (navbar-toggler) va keraksiz collapse elementlari olib tashlandi --}}
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('medicines.index') }}">Dorilar Ro'yxati</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        {{-- Barcha View'larning asosiy kontenti shu yerga tushadi --}}
        @yield('content') 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @stack('scripts') 

</body>

@push('scripts')
<script>
    // AJAX orqali o'chirish skripti
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (!confirm('Haqiqatdan ham o\'chirmoqchimisiz?')) {
                return;
            }
            const medicineId = this.getAttribute('data-id');
            const row = this.closest('tr'); 
            fetch(`/medicines/${medicineId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('O\'chirishda xatolik yuz berdi!');
                }
                return response.json();
            })
            .then(data => {
                row.remove(); 
                alert(data.message); 
            })
            .catch(error => {
                console.error('Xatolik:', error);
                alert('Xatolik yuz berdi: ' + error.message);
            });
        });
    });
</script>
@endpush
</html>