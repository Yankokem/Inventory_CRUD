@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Inventory Items</h2>
    <a href="{{ route('inventory.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New Item
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-nowrap">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Item Name</th>
                        <th>Bar Code</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $item->itemName }}</td>
                        <td class="text-secondary">{{ $item->barNumber ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->category ?? 'N/A' }}</span></td>
                        <td>{{ $item->brand ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $item->stockQty < 10 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} rounded-pill px-3 py-1">
                                {{ $item->stockQty }}
                            </span>
                        </td>
                        <td class="fw-bold">${{ number_format($item->unitPrice, 2) }}</td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('inventory.show', $item->itemID) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('inventory.edit', $item->itemID) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('inventory.destroy', $item->itemID) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            <p class="mb-0">No inventory items found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
