@extends('layouts.user')

@section('content')
<section id="show-rest" class="flex">
    <div class="container-show">
        <div class="content flex">
            <div class="w50 lef">
                <h1>Ordini Ricevuti</h1>

                @if($orders->isEmpty())
                    <p>Nessun ordine disponibile.</p>
                @else
                    <ul class="pl-2">
                        @foreach($orders as $order)
                            <li>
                                <strong>{{ $order->customer_name }} {{ $order->customer_surname }}</strong>
                                - {{ number_format($order->total, 2) }} €
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="w50 rig">
                <h2>Piatti del Menu</h2>
                @if($foods->isEmpty())
                    <p>Nessun piatto disponibile.</p>
                @else
                    <ul>
                        @foreach($foods as $food)
                            <li>{{ $food->name }} - {{ number_format($food->price, 2) }} €</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
