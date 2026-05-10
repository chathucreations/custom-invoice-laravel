@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number . ' - Invoice Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Invoice {{ $invoice->invoice_number }}</h2>
    <div>
        @if($invoice->status !== 'Paid')
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="bi bi-cash-coin"></i> Add Payment
            </button>
        @endif
        <a href="{{ route('invoices.pdf.preview', $invoice) }}" class="btn btn-outline-success" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Preview PDF
        </a>
        <a href="{{ route('invoices.pdf.download', $invoice) }}" class="btn btn-outline-success">
            <i class="bi bi-download"></i> Download PDF
        </a>
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5 class="mb-2">From:</h5>
                @if($company)
                    @if($company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="Company Logo" style="max-height: 60px;" class="mb-2">
                    @endif
                    <p class="mb-1"><strong>{{ $company->name }}</strong></p>
                    @if($company->address)
                        <p class="mb-1">{{ nl2br(e($company->address)) }}</p>
                    @endif
                    @if($company->email)
                        <p class="mb-1"><i class="bi bi-envelope"></i> {{ $company->email }}</p>
                    @endif
                    @if($company->phone)
                        <p class="mb-1"><i class="bi bi-phone"></i> {{ $company->phone }}</p>
                    @endif
                @else
                    <p class="text-muted">Company settings not configured. <a href="{{ route('settings.edit') }}">Configure now</a></p>
                @endif
            </div>
            <div class="col-md-6 text-md-end">
                <h5 class="mb-2">Bill To:</h5>
                <p class="mb-1"><strong>{{ $invoice->customer->name }}</strong></p>
                @if($invoice->customer->address)
                    <p class="mb-1">{{ nl2br(e($invoice->customer->address)) }}</p>
                @endif
                @if($invoice->customer->email)
                    <p class="mb-1"><i class="bi bi-envelope"></i> {{ $invoice->customer->email }}</p>
                @endif
                @if($invoice->customer->phone)
                    <p class="mb-1"><i class="bi bi-phone"></i> {{ $invoice->customer->phone }}</p>
                @endif
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <strong>Invoice #:</strong> {{ $invoice->invoice_number }}
            </div>
            <div class="col-md-3">
                <strong>Invoice Date:</strong> {{ $invoice->invoice_date->format('M d, Y') }}
            </div>
            <div class="col-md-3">
                <strong>Due Date:</strong> {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : '-' }}
            </div>
            <div class="col-md-3">
                <strong>Status:</strong>
                @if($invoice->status === 'Paid')
                    <span class="badge bg-success">Paid</span>
                @elseif($invoice->status === 'Partial')
                    <span class="badge bg-warning text-dark">Partial</span>
                @else
                    <span class="badge bg-danger">Unpaid</span>
                @endif
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Item Name</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rs. {{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end">Rs. {{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                    <td class="text-end">Rs. {{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                @if($invoice->discount > 0)
                    <tr>
                        <td colspan="4" class="text-end"><strong>Discount:</strong></td>
                        <td class="text-end">-Rs. {{ number_format($invoice->discount, 2) }}</td>
                    </tr>
                @endif
                <tr class="table-primary">
                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                    <td class="text-end fw-bold">Rs. {{ number_format($invoice->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="row justify-content-end mt-4">
            <div class="col-md-5">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title mb-3">Payment Summary</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td>Total Amount:</td>
                                <td class="text-end fw-bold">Rs. {{ number_format($invoice->total, 2) }}</td>
                            </tr>
                            <tr>
                                <td>Total Paid:</td>
                                <td class="text-end text-success">Rs. {{ number_format($invoice->paid_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td>Balance Due:</td>
                                <td class="text-end text-danger fw-bold">Rs. {{ number_format($invoice->balance, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if($invoice->notes)
            <div class="mt-4">
                <h6>Notes:</h6>
                <p class="text-muted">{{ $invoice->notes }}</p>
            </div>
        @endif
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Transaction History</h5>
    </div>
    <div class="card-body">
        @if($invoice->transactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->payment_date->format('M d, Y') }}</td>
                                <td class="text-success fw-bold">Rs. {{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ $transaction->payment_method ?? '-' }}</td>
                                <td>{{ $transaction->notes ?? '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPaymentModal{{ $transaction->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('transactions.destroy', [$invoice, $transaction]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editPaymentModal{{ $transaction->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('transactions.update', [$invoice, $transaction]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Payment</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Amount</label>
                                                    <input type="number" step="0.01" class="form-control" name="amount" value="{{ $transaction->amount }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Date</label>
                                                    <input type="date" class="form-control" name="payment_date" value="{{ $transaction->payment_date->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Payment Method</label>
                                                    <input type="text" class="form-control" name="payment_method" value="{{ $transaction->payment_method }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Notes</label>
                                                    <textarea class="form-control" name="notes" rows="2">{{ $transaction->notes }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Payment</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">No payments recorded yet.</p>
        @endif
    </div>
</div>

<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('transactions.store', $invoice) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" name="amount" max="{{ $invoice->balance }}" value="{{ $invoice->balance }}" required>
                        <small class="text-muted">Maximum: Rs. {{ number_format($invoice->balance, 2) }}</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="payment_date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" name="payment_method">
                            <option value="">Select Method</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Check">Check</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($invoice->customer->note)
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Customer Note</h5>
        </div>
        <div class="card-body">
            {!! $invoice->customer->note !!}
        </div>
    </div>
@endif
@endsection
