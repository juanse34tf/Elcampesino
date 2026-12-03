@extends('layouts.vendedor')

@section('contenido')

<div class="mb-8">

    <h1 class="text-4xl font-black text-[#0F3D2F]">
        Alertas de Inventario
    </h1>

    <p class="text-slate-500 mt-2">
        Consulta rápida de productos y lotes que requieren atención.
    </p>

</div>

<!-- KPI -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-2xl p-6 shadow">

        <p class="text-slate-500 text-sm">
            Productos Agotados
        </p>

        <p class="text-4xl font-black text-rose-600 mt-2">
            {{ $productosAgotados->count() }}
        </p>

    </div>

    <div class="bg-white rounded-2xl p-6 shadow">

        <p class="text-slate-500 text-sm">
            Stock Bajo
        </p>

        <p class="text-4xl font-black text-amber-600 mt-2">
            {{ $productosStockBajo->count() }}
        </p>

    </div>

    <div class="bg-white rounded-2xl p-6 shadow">

        <p class="text-slate-500 text-sm">
            Próximos a Vencer
        </p>

        <p class="text-4xl font-black text-orange-600 mt-2">
            {{ $lotesCriticos->count() + $lotesProximos->count() }}
        </p>

    </div>

</div>
<div class="bg-white rounded-2xl shadow p-6 mb-8">

    <h2 class="text-xl font-bold text-rose-600 mb-4">
        🔴 Productos Agotados
    </h2>

    <div class="space-y-3">

        @forelse($productosAgotados as $prod)

            <div class="border rounded-xl p-4">

                <h3 class="font-bold">
                    {{ $prod->nombre }}
                </h3>

                <p class="text-sm text-slate-500">
                    {{ $prod->categoria->nombre ?? 'Sin categoría' }}
                </p>

            </div>

        @empty

            <p class="text-slate-400">
                No existen productos agotados.
            </p>

        @endforelse

    </div>

</div>
<div class="bg-white rounded-2xl shadow p-6 mb-8">

    <h2 class="text-xl font-bold text-amber-600 mb-4">
        🟠 Stock Bajo
    </h2>

    @forelse($productosStockBajo as $prod)

        <div class="border rounded-xl p-4 mb-3">

            <h3 class="font-bold">
                {{ $prod->nombre }}
            </h3>

            <p>
                Disponible:
                {{ number_format($prod->stock_total,2) }}
                {{ $prod->unidad_medida }}
            </p>

        </div>

    @empty

        <p class="text-slate-400">
            No hay productos con stock bajo.
        </p>

    @endforelse

</div>
<div class="bg-white rounded-2xl shadow p-6">

    <h2 class="text-xl font-bold text-orange-600 mb-4">
        🟡 Próximos a vencer
    </h2>

    @forelse($lotesCriticos as $lote)

        <div class="border rounded-xl p-4 mb-3">

            <h3 class="font-bold">

                {{ $lote->producto->nombre }}

            </h3>

            <p>

                Lote:
                {{ $lote->numero_lote }}

            </p>

            <p class="text-rose-600 font-bold">

                Vence en
                {{ $lote->dias_para_vencer }}
                días

            </p>

        </div>

    @empty

        <p class="text-slate-400">

            No existen lotes críticos.

        </p>

    @endforelse

</div>
@endsection
