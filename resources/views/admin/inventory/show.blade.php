@extends('admin.layout')

@section('title', 'Stock history')

@section('crumbs')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
    <a href="{{ route('admin.inventory.index') }}">Inventory</a> /
    <span>{{ $variant->sku }}</span>
@endsection

@section('content')
    <x-admin.titlebar title="Stock movement history"/>
    <x-admin.card>
        <p>{{ $variant->product?->name }} · {{ $variant->sku }}</p>
        <p>Current stock: {{ $variant->stock_on_hand }}</p>
        <p>Availability: {{ $variant->availability()->label() }}</p>
        <form class="admin-form" method="post" action="{{ route('admin.inventory.adjust', $variant) }}" data-admin-busy>
            @csrf
            <section>
                <h2>Authorized stock adjustment</h2>
                <x-ui.field id="stock" label="New stock quantity" type="number" value="{{ old('stock', $variant->stock_on_hand) }}" min="0" required/>
                <div class="field">
                    <label class="field__label" for="reason">Reason</label>
                    <select class="control" id="reason" name="reason" required>
                        @foreach (['adjustment' => 'Adjustment', 'recount' => 'Recount', 'damage' => 'Damage', 'correction' => 'Correction'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.field id="note" label="Note" value="{{ old('note') }}"/>
                <x-admin.button type="submit">Save stock</x-admin.button>
            </section>
        </form>
    </x-admin.card>
    <x-admin.card>
        <h2>History</h2>
        @if ($variant->stockMovements->isEmpty())
            <x-admin.empty>No stock movements have been recorded.</x-admin.empty>
        @else
            <x-admin.table>
                    <thead><tr><th>Date</th><th>Change</th><th>Balance</th><th>Reason</th><th>Administrator</th><th>Note</th></tr></thead>
                    <tbody>
                        @foreach ($variant->stockMovements as $movement)
                            <tr>
                                <td>{{ $movement->created_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                                <td>{{ $movement->quantity_change }}</td>
                                <td>{{ $movement->balance_after }}</td>
                                <td>{{ $movement->reason }}</td>
                                <td>{{ $movement->user?->name ?? 'System' }}</td>
                                <td>{{ $movement->note }}</td>
                            </tr>
                        @endforeach
                    </tbody>
            </x-admin.table>
        @endif
    </x-admin.card>
@endsection
