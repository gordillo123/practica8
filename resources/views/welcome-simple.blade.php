@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('messages.Welcome') }}</div>

                <div class="card-body">
                    @guest
                                <h4>Bienvenido invitado!!!</h4>
                                {{-- <p class="mb-4">Por favor, inicia sesión para acceder al menú principal.</p> --}}
                                <p class="mt-4">Aquí puedes acceder a la información de contenido público</p>
                            @else
                                <h4>¡Hola, {{ Auth::user()->name }} !</h4>
                                <p class="mb-4">Has iniciado sesión correctamente.</p>
                                <p class="mb-4">En breve serás redireccionado...</p>
                                <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Ir al Menú Principal') }}</a>
                            @endguest
                        </div>
                    </div>

                    {{-- Products Section with Pagination --}}
                    @if(isset($products) && $products->count() > 0)
                        <div class="col-md-12 mt-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Productos Disponibles</h5>
                                    <small class="text-muted">Página {{ $products->currentPage() }} de {{ $products->lastPage() }} • {{ $products->total() }} productos totales • 3 filas × 4 productos</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($products as $product)
                                            <div class="col-md-3 mb-4">
                                                <div class="card h-100">
                                                    @if($product->hasImage())
                                                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                                    @else
                                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                                        </div>
                                                    @endif
                                                    <div class="card-body d-flex flex-column">
                                                        <h6 class="card-title">{{ $product->name }}</h6>
                                                        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 100) }}</p>
                                                        <div class="mt-auto">
                                                            <strong class="text-success">${{ number_format($product->price, 2) }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Pagination --}}
                                    @if($products->hasPages())
                                        <nav aria-label="Product pagination">
                                            <ul class="pagination justify-content-center">
                                                {{-- Previous Page Link --}}
                                                @if ($products->onFirstPage())
                                                    <li class="page-item disabled"><span class="page-link">Anterior</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">Anterior</a></li>
                                                @endif

                                                {{-- Pagination Elements --}}
                                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                                    @if ($page == $products->currentPage())
                                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                                    @else
                                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                                    @endif
                                                @endforeach

                                                {{-- Next Page Link --}}
                                                @if ($products->hasMorePages())
                                                    <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">Siguiente</a></li>
                                                @else
                                                    <li class="page-item disabled"><span class="page-link">Siguiente</span></li>
                                                @endif
                                            </ul>
                                        </nav>

                                        <div class="text-center text-muted small">
                                            Mostrando {{ $products->firstItem() }} a {{ $products->lastItem() }} de {{ $products->total() }} productos
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @elseif(isset($products))
                        <div class="col-md-12 mt-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
                                    <h5 class="mt-3">No hay productos disponibles</h5>
                                    <p class="text-muted">Estamos trabajando en agregar productos increíbles para ti</p>
                                    @auth
                                        <a href="{{ route('productos.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Agregar primer producto
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .gap-3 {
        gap: 1rem;
    }
    .d-flex {
        display: flex;
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script>
@auth
    // redireccinar a home en 5 segs
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 2000);
@endauth

</script>
@endpush
