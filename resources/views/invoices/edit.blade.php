@extends('layouts.app')

@section('title', 'Edit Invoice ' . $invoice->invoice_number . ' - Invoice Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Invoice {{ $invoice->invoice_number }}</h2>
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoice-form">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="invoice_number" class="form-label">Invoice Number</label>
                    <input type="text" class="form-control" id="invoice_number" name="invoice_number" value="{{ $invoice->invoice_number }}" readonly>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" required>
                    @error('invoice_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '') }}">
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="1">{{ old('notes', $invoice->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Invoice Items</h5>

            <div class="table-responsive">
                <table class="table table-bordered" id="items-table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Item Name</th>
                            <th style="width: 15%;">Quantity</th>
                            <th style="width: 20%;">Unit Price</th>
                            <th style="width: 20%;">Total (Rs.)</th>
                            <th style="width: 5%;"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        @foreach($invoice->items as $index => $item)
                            <tr class="item-row">
                                <td>
                                    <input type="text" name="items[{{ $index }}][item_name]" class="form-control" value="{{ old('items.' . $index . '.item_name', $item->item_name) }}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-qty" min="1" value="{{ old('items.' . $index . '.quantity', $item->quantity) }}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][unit_price]" class="form-control item-price" min="0" step="0.01" value="{{ old('items.' . $index . '.unit_price', $item->unit_price) }}" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control item-total" readonly value="{{ number_format($item->line_total, 2) }}">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-row" {{ $invoice->items->count() <= 1 ? 'disabled' : '' }}>
                                        <i class="bi bi-x"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="add-row">
                <i class="bi bi-plus-lg"></i> Add Item
            </button>

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <table class="table table-bordered">
                        <tr>
                            <th>Subtotal (Rs.)</th>
                            <td id="subtotal-display">Rs. {{ number_format($invoice->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Discount (Rs.)</th>
                            <td>
                                <input type="number" class="form-control form-control-sm" id="discount" name="discount" min="0" step="0.01" value="{{ old('discount', $invoice->discount) }}">
                            </td>
                        </tr>
                        <tr class="table-primary">
                            <th>Total (Rs.)</th>
                            <td id="total-display" class="fw-bold">Rs. {{ number_format($invoice->total, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Invoice
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let rowCount = {{ $invoice->items->count() }};

    function calculateTotals() {
        let subtotal = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const lineTotal = qty * price;
            row.querySelector('.item-total').value = lineTotal.toFixed(2);
            subtotal += lineTotal;
        });

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const total = subtotal - discount;

        document.getElementById('subtotal-display').textContent = 'Rs. ' + subtotal.toFixed(2);
        document.getElementById('total-display').textContent = 'Rs. ' + total.toFixed(2);
    }

    document.getElementById('items-body').addEventListener('input', function(e) {
        if (e.target.classList.contains('item-qty') || e.target.classList.contains('item-price')) {
            calculateTotals();
        }
    });

    document.getElementById('discount').addEventListener('input', calculateTotals);

    document.getElementById('add-row').addEventListener('click', function() {
        const tbody = document.getElementById('items-body');
        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td>
                <input type="text" name="items[${rowCount}][item_name]" class="form-control" required>
            </td>
            <td>
                <input type="number" name="items[${rowCount}][quantity]" class="form-control item-qty" min="1" value="1" required>
            </td>
            <td>
                <input type="number" name="items[${rowCount}][unit_price]" class="form-control item-price" min="0" step="0.01" value="0.00" required>
            </td>
            <td>
                <input type="text" class="form-control item-total" readonly value="0.00">
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-row">
                    <i class="bi bi-x"></i>
                </button>
            </td>
        `;
        tbody.appendChild(newRow);
        rowCount++;

        document.querySelectorAll('.remove-row').forEach(btn => btn.disabled = false);
    });

    document.getElementById('items-body').addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('.item-row').remove();
            calculateTotals();

            const rows = document.querySelectorAll('.item-row');
            if (rows.length === 1) {
                rows[0].querySelector('.remove-row').disabled = true;
            }
        }
    });
</script>
@endpush
