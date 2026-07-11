@extends($activeTemplate . 'layouts.master')
@section('title', 'Transfer Funds')
@section('content')
@include($activeTemplate.'layouts.breadcrumb')
<div class="container py-4">
    {{-- 
    <div class="row mb-4">
        @foreach($bonusFields as $field => $data)
            @if($data['amount'] > 0)
            <div class="mb-2 col-sm-6 col-md-3">
                <div class="card border-0  {{ $data['bg'] }}  text-white shadow-sm rounded-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-0">{{ showAmount($data['amount']) }}</h5>
                                <small>{{ $data['label'] }}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-coins fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
            
    </div>
    --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
               
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                     <!-- Stats Cards -->
                     <div class="row mb-4">
                        @foreach($bonusFields as $field => $data)
                            @if($data['amount'] > 0)
                            <div class="mb-2 col-sm-6 col-md-3">
                                <div class="card border-0  {{ $data['bg'] }}  text-white shadow-sm rounded-3">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fw-bold mb-0">{{ showAmount($data['amount']) }}</h5>
                                                <small>{{ $data['label'] }}</small>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-coins fa-2x opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                            
                    </div>



                    <!-- Available Funds Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5 class="alert-heading">Available Funds Summary</h5>
                                <div class="row">
                                    <div class="col-12 mt-2">
                                        <strong>Total Available for Transfer:</strong> 
                                        <span class="text-success">{{ showAmount($totalAvailable, 2) }}</span>
                                    </div>
                                    <div class="col-12">
                                        <strong>Current Balance:</strong> 
                                        <span class="text-primary">{{ showAmount(auth()->user()->balance, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transfer Forms -->
                    <div class="row">
                        <!-- Transfer Specific Amount -->
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Transfer Bonus</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user.transfer.execute') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <label for="source_field">Transfer From:</label>
                                            <select name="source_field" id="source_field" class="form-control" required>
                                                <option value="">Select Source</option>
                                                @foreach($bonusFields as $field => $data)
                                                    @if($data['amount'] > 0)
                                                        <option value="{{ $field }}" data-available="{{ $data['amount'] }}">
                                                            {{ $data['label'] }} ({{ showAmount($data['amount'], 2) }})
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="amount">Amount to Transfer:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">{{ gs('cur_sym')}}</span>
                                                </div>
                                                <input type="number" name="amount" id="amount" class="form-control" 
                                                       step="0.01" min="0.01" placeholder="0.00" required>
                                            </div>
                                            <small class="form-text text-muted">
                                                Available: <span id="availableAmount">{{ gs('cur_sym')}}0.00</span>
                                            </small>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block">
                                            Transfer Amount
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Transfer Pairing bonus</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('user.transfer.execute') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <label for="source_field">Transfer From:</label>
                                            <select name="source_field" id="source_field" class="form-control" required>
                                                <option value="">Select Source</option>
                                                @foreach($bonusPairingFields as $field => $data)
                                                    @if($data['amount'] > 0)
                                                        <option value="{{ $field }}" data-available="{{ $data['amount'] }}">
                                                            {{ $data['label'] }} ({{ showAmount($data['amount'], 2) }})
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="amount">Amount to Transfer:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">{{ gs('cur_sym')}}</span>
                                                </div>
                                                <input type="number" name="amount" id="amount1" class="form-control" 
                                                       step="0.01" min="0.01" placeholder="0.00" required>
                                            </div>
                                            <small class="form-text text-muted">
                                                Available: <span id="availableAmount1">{{ gs('cur_sym')}}0.00</span>
                                            </small>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block">
                                            Transfer Amount
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Quick Transfer Options -->
                        {{--
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Quick Transfer Options</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Transfer All from Specific Field -->
                                    <form action="{{ route('user.transfer.all') }}" method="POST" class="mb-3">
                                        @csrf
                                        <div class="form-group">
                                            <label>Transfer All From:</label>
                                            <select name="source_field1" class="form-control" required>
                                                <option value="">Select Source</option>
                                                @foreach($bonusFields as $field => $data)
                                                    @if($data['amount'] > 0)
                                                        <option value="{{ $field }}">
                                                            {{ $data['label'] }} ({{ showAmount($data['amount'], 2) }})
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-info btn-block">
                                            Transfer All from Selected
                                        </button>
                                    </form>

                                    <!-- Transfer All from All Fields -->
                                    @if($totalAvailable > 0)
                                        <form action="{{ route('user.transfer.all-bonuses') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-block">
                                                Transfer All from All Bonus Fields ({{ showAmount($totalAvailable, 2) }})
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        --}}
                    </div>

                    <!-- Transfer History -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Transfer History</h5>
                                </div>
                                <div class="card-body">
                                    @if($transfers->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Source</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($transfers as $transfer)
                                                        <tr>
                                                            <td>{{ $transfer->created_at->format('M d, Y H:i') }}</td>
                                                            <td>{{ $transfer->source_label }}</td>
                                                            <td class="text-success">+ ${{ number_format($transfer->amount, 2) }}</td>
                                                            <td>
                                                                <span class="{{ $transfer->status_badge_class }}">
                                                                    {{ $transfer->status_text }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            {{ $transfers->links() }}
                                        </div>
                                    @else
                                        <p class="text-center text-muted">No transfer history found.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Update available amount when source field changes
    $('#source_field').change(function() {
        const selectedOption = $(this).find('option:selected');
        const availableAmount = selectedOption.data('available') || 0;
        $('#availableAmount').text('₦' + parseFloat(availableAmount).toFixed(2));
        $('#amount').attr('max', availableAmount);
    });

    // Set max amount when input changes
    $('#amount').on('input', function() {
        const maxAmount = parseFloat($(this).attr('max')) || 0;
        const currentAmount = parseFloat($(this).val()) || 0;
        
        if (currentAmount > maxAmount) {
            $(this).val(maxAmount.toFixed(2));
        }
    });
});
</script>
@endpush

@push('style')
<style>
.badge {
    padding: 0.5em 0.75em;
    font-size: 0.875em;
}
.badge-warning {
    background-color: #ffc107;
    color: #212529;
}
.badge-success {
    background-color: #28a745;
    color: white;
}
.badge-danger {
    background-color: #dc3545;
    color: white;
}
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
</style>
@endpush
