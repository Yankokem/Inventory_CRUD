@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Item Details</h2>
            <div class="btn-group">
                <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">
                    &larr; Back
                </a>
                <a href="{{ route('inventory.edit', $inventory->itemID) }}" class="btn btn-primary">
                    Edit Item
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <h5 class="text-secondary mb-3 pb-2 border-bottom">Basic Information</h5>
                <dl class="row mb-4">
                    <dt class="col-sm-4 text-muted">Item Name</dt>
                    <dd class="col-sm-8 fw-bold">{{ $inventory->itemName }}</dd>

                    <dt class="col-sm-4 text-muted">Category</dt>
                    <dd class="col-sm-8">{{ $inventory->category ?: 'N/A' }}</dd>

                    <dt class="col-sm-4 text-muted">Brand</dt>
                    <dd class="col-sm-8">{{ $inventory->brand ?: 'N/A' }}</dd>

                    <dt class="col-sm-4 text-muted">Description</dt>
                    <dd class="col-sm-8">{{ $inventory->description ?: 'N/A' }}</dd>
                </dl>

                <h5 class="text-secondary mb-3 pb-2 border-bottom">Stock & Pricing</h5>
                <dl class="row mb-4">
                    <dt class="col-sm-4 text-muted">Stock Quantity</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $inventory->stockQty < 10 ? 'bg-danger text-white' : 'bg-success text-white' }} p-2">
                             {{ $inventory->stockQty }} Units
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Unit Price</dt>
                    <dd class="col-sm-8 fw-bold">${{ number_format($inventory->unitPrice, 2) }}</dd>

                    <dt class="col-sm-4 text-muted">Last Buy Date</dt>
                    <dd class="col-sm-8">{{ $inventory->lastBuyDate ? date('F j, Y', strtotime($inventory->lastBuyDate)) : 'N/A' }}</dd>
                </dl>

                <h5 class="text-secondary mb-3 pb-2 border-bottom">Location & Tracking</h5>
                <dl class="row">
                    <dt class="col-sm-4 text-muted">Bar Code / SKU</dt>
                    <dd class="col-sm-8 font-monospace">{{ $inventory->barNumber ?: 'N/A' }}</dd>

                    <dt class="col-sm-4 text-muted">Shelf Number</dt>
                    <dd class="col-sm-8">{{ $inventory->shelfNumber ?: 'N/A' }}</dd>

                    <dt class="col-sm-4 text-muted">Box/Level</dt>
                    <dd class="col-sm-8">{{ $inventory->boxLevel ?: 'N/A' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
