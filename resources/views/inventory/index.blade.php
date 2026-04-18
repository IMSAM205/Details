@extends('layouts.app')

@section('title', 'Inventory & Stock')

@section('content')
<div class="page-header">
    <h1 class="page-title">Stock Management</h1>
    <button onclick="openModal('addModal')" class="btn btn-primary">
        <ion-icon name="add-outline"></ion-icon> Add Product
    </button>
</div>

@if(session('success'))
<div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
    {{ session('success') }}
</div>
@endif

<div class="glass-card">
    <div class="table-responsive">
        <table class="standard-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Stock Quantity</th>
                    <th>Unit Price</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><code style="font-weight: 600;">{{ $item->sku }}</code></td>
                    <td>{{ $item->product_name }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            {{ $item->quantity }}
                            @if($item->quantity <= $item->min_threshold)
                                <ion-icon name="warning-outline" style="color: #ef4444; font-size: 1.2rem;"></ion-icon>
                            @endif
                        </div>
                    </td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->supplier ?? 'Direct' }}</td>
                    <td>
                        @if($item->quantity <= 0)
                            <span class="status-badge" style="background: #fee2e2; color: #991b1b;">Out of Stock</span>
                        @elseif($item->quantity <= $item->min_threshold)
                            <span class="status-badge" style="background: #fef9c3; color: #854d0e;">Low Stock</span>
                        @else
                            <span class="status-badge" style="background: #dcfce7; color: #166534;">In Stock</span>
                        @endif
                    </td>
                    <td>
                        <button onclick="editStock({{ $item->id }}, '{{ $item->quantity }}', '{{ $item->min_threshold }}', '{{ $item->unit_price }}')" style="background:none;border:none;cursor:pointer;color:var(--primary);font-size:1.2rem;"><ion-icon name="refresh-outline"></ion-icon></button>
                        <form action="{{ route('inventory.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Remove product?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:#ef4444;font-size:1.2rem;margin-left:0.5rem;"><ion-icon name="trash-outline"></ion-icon></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem;">Inventory is currently empty.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 500px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Add Product to Stock</h3>
        <form action="{{ route('inventory.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Product Name</label>
                <input type="text" name="product_name" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">SKU</label>
                <input type="text" name="sku" placeholder="e.g. PRD-001" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Quantity</label>
                    <input type="number" name="quantity" value="0" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                </div>
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Min Threshold</label>
                    <input type="number" name="min_threshold" value="10" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
                </div>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Unit Price ($)</label>
                <input type="number" step="0.01" name="unit_price" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('addModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index: 2000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; background: white; margin: auto;">
        <h3 style="margin-bottom: 1rem; margin-top: 0;">Adjust Stock Level</h3>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">New Quantity</label>
                <input type="number" name="quantity" id="editQuantity" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Low Stock Alert @</label>
                <input type="number" name="min_threshold" id="editThreshold" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">New Unit Price ($)</label>
                <input type="number" step="0.01" name="unit_price" id="editPrice" required style="width:100%; padding:0.75rem; border:1px solid #ccc; border-radius:8px;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem;">
                <button type="button" onclick="closeModal('editModal')" class="btn" style="background:#e5e7eb;">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Catalog</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    function editStock(id, qty, threshold, price) {
        document.getElementById('editForm').action = "/inventory/" + id;
        document.getElementById('editQuantity').value = qty;
        document.getElementById('editThreshold').value = threshold;
        document.getElementById('editPrice').value = price;
        openModal('editModal');
    }
</script>
@endpush
@endsection
