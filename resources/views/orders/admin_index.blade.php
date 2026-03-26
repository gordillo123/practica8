@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="font-family:'Outfit',sans-serif;font-size:32px;">Historial de Ventas (Admin)</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill fw-semibold px-4">
            <i class="bi bi-arrow-left me-2"></i>Volver al Panel
        </a>
    </div>

    @if($orders->count() > 0)
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="premium-card p-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4">
                            <div>
                                <h5 class="fw-bold mb-1" style="color:#111;">Pedido #{{ $order->id }}</h5>
                                <p class="text-muted mb-0 small">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d M Y, h:i A') }}
                                    <span class="mx-2">|</span>
                                    <i class="bi bi-person-fill me-1"></i>{{ $order->user ? $order->user->name : 'Usuario Eliminado' }}
                                </p>
                            </div>
                            <div class="mt-3 mt-md-0 d-flex flex-column align-items-md-end">
                                <span class="badge rounded-pill px-3 py-2 mb-2" style="background:{{ $order->status == 'completed' ? '#def7ec' : ($order->status == 'pending' ? '#fff3cd' : '#f8d7da') }}; color:{{ $order->status == 'completed' ? '#03543f' : ($order->status == 'pending' ? '#856404' : '#721c24') }}">
                                    @if($order->status == 'completed')
                                        <i class="bi bi-check-circle-fill me-1"></i>Completado
                                    @elseif($order->status == 'pending')
                                        <i class="bi bi-clock-fill me-1"></i>Pendiente
                                    @else
                                        <i class="bi bi-x-circle-fill me-1"></i>Fallido o Cancelado
                                    @endif
                                </span>
                                <h4 class="fw-bold mb-0" style="color:#f53003;">${{ number_format($order->total, 2) }}</h4>
                            </div>
                        </div>

                        <div class="row g-3">
                            @foreach($order->items as $item)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="d-flex align-items-center bg-light rounded-4 p-3 h-100 border border-light transition-all hover-shadow">
                                        <div class="flex-shrink-0" style="width: 60px; height: 60px; border-radius: 12px; overflow: hidden; background: #fff;">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-100 h-100 object-fit-cover">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary text-white">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="fw-semibold mb-1 text-truncate" style="max-width: 150px;">
                                                {{ $item->product ? $item->product->name : 'Producto Eliminado' }}
                                            </h6>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-muted small">{{ $item->quantity }}x</span>
                                                <span class="fw-bold text-dark">${{ number_format($item->price, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                             <div class="text-muted small">
                                 <strong>Método:</strong> {{ ucfirst($order->payment_method) }}
                                 @if($order->payment_id) | <strong>ID Pago:</strong> <span class="text-xs">{{ $order->payment_id }}</span> @endif
                             </div>
                             <div class="d-flex gap-2">
                                 @if(Route::has('order.receipt'))
                                 <a href="{{ route('order.receipt', $order->id) }}" class="btn btn-sm btn-light rounded-pill px-4 fw-semibold border">
                                    <i class="bi bi-receipt me-1"></i>Ver Recibo
                                </a>
                                @endif
                                @if(Route::has('order.ticket'))
                                <a href="{{ route('order.ticket', $order->id) }}" target="_blank" class="btn btn-sm px-4 text-white fw-semibold rounded-pill" style="background:linear-gradient(135deg,#f53003,#ff750f);">
                                    <i class="bi bi-printer me-1"></i>Ticket Térmico
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-5 d-flex justify-content-center">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="premium-card p-5 text-center my-5 d-flex flex-column align-items-center justify-content-center" style="min-height:400px;">
            <div class="mb-4 text-muted" style="font-size: 64px; opacity: 0.5;">
                <i class="bi bi-shop"></i>
            </div>
            <h3 class="fw-bold mb-3" style="font-family:'Outfit',sans-serif;">Aún no hay ventas registradas</h3>
            <p class="text-muted mx-auto" style="max-width:400px;">Las compras que realicen tus clientes aparecerán aquí.</p>
        </div>
    @endif
</div>

<style>
.hover-shadow { transition: all 0.3s ease; }
.hover-shadow:hover { 
    box-shadow: 0 10px 20px rgba(0,0,0,0.05); 
    transform: translateY(-2px);
    border-color: #f53003 !important;
}
</style>
@endsection
