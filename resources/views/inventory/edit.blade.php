@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Edit Item</h2>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">
                &larr; Back to List
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('inventory.update', $inventory->itemID) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h5 class="text-secondary mb-3 pb-2 border-bottom">Basic Information</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="itemName" class="form-label">Item Name *</label>
                            <input type="text" class="form-control" id="itemName" name="itemName" value="{{ $inventory->itemName }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" value="{{ $inventory->category }}">
                        </div>
                        <div class="col-md-6">
                            <label for="brand" class="form-label">Brand</label>
                            <input type="text" class="form-control" id="brand" name="brand" value="{{ $inventory->brand }}">
                        </div>
                        <div class="col-md-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ $inventory->description }}</textarea>
                        </div>
                    </div>

                    <h5 class="text-secondary mb-3 pb-2 border-bottom">Stock & Pricing</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="stockQty" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="stockQty" name="stockQty" value="{{ $inventory->stockQty }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="unitPrice" class="form-label">Unit Price ($)</label>
                            <input type="number" step="0.01" class="form-control" id="unitPrice" name="unitPrice" value="{{ $inventory->unitPrice }}">
                        </div>
                        <div class="col-md-4">
                            <label for="lastBuyDate" class="form-label">Last Buy Date</label>
                            <input type="date" class="form-control" id="lastBuyDate" name="lastBuyDate" value="{{ $inventory->lastBuyDate }}">
                        </div>
                    </div>

                    <h5 class="text-secondary mb-3 pb-2 border-bottom">Location & Tracking</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="barNumber" class="form-label">Bar Code / SKU</label>
                            <input type="text" class="form-control" id="barNumber" name="barNumber" value="{{ $inventory->barNumber }}">
                        </div>
                        <div class="col-md-4">
                            <label for="shelfNumber" class="form-label">Shelf Number</label>
                            <input type="text" class="form-control" id="shelfNumber" name="shelfNumber" value="{{ $inventory->shelfNumber }}">
                        </div>
                        <div class="col-md-4">
                            <label for="boxLevel" class="form-label">Box/Level</label>
                            <input type="text" class="form-control" id="boxLevel" name="boxLevel" value="{{ $inventory->boxLevel }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                         <a href="{{ route('inventory.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
