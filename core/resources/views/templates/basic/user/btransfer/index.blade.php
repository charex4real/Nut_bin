@extends($activeTemplate . 'layouts.master')
@section('title', 'Transfer Funds')
@section('content')
    @include($activeTemplate.'layouts.breadcrumb')
<div class="container">
    <div class="min-vh-100 bg-gradient-to-b from-emerald-50 to-white">
        <!-- Animated Leaves Background -->
        <div class="floating-leaves">
            <div class="leaf leaf-1"></div>
            <div class="leaf leaf-2"></div>
            <div class="leaf leaf-3"></div>
            <div class="leaf leaf-4"></div>
            <div class="leaf leaf-5"></div>
        </div>

        <div class="container py-3">
            <!-- Header Section -->
            
            <!-- <div class="text-center mb-6">
                <div class="header-icon mb-4">
                    <div class="icon-circle bg-gradient-to-br from-emerald-500 to-green-600 shadow-lg">
                        <i class="fas fa-bolt text-white fa-2x"></i>
                    </div>
                    <div class="icon-ring"></div>
                </div>
                <h1 class="display-5 fw-bold text-emerald-900 mb-3 animate-character-green">
                    B<span class="text-green-600">Transfer</span>
                </h1>
                <p class="lead text-green-700">
                    Fast, secure, and eco-friendly balance transfers ⚡
                </p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <div class="badge bg-emerald-100 text-emerald-800 px-3 py-2 rounded-pill">
                        <i class="fas fa-bolt me-1"></i>Instant Processing
                    </div>
                    <div class="badge bg-green-100 text-green-800 px-3 py-2 rounded-pill">
                        <i class="fas fa-lock me-1"></i>Bank-Level Security
                    </div>
                    <div class="badge bg-teal-100 text-teal-800 px-3 py-2 rounded--pill text-dark">
                        <i class="fas fa-leaf me-1"></i>Zero Fees
                    </div>
                </div>
            </div> -->
            <div class="row g-4">
                 <div class="col-lg-12">
                    <!-- Statistics Card -->
                    <div class="card border-0 shadow-sm rounded-xl mb-4 bg-white">
                        <div class="card-header bg-white border-bottom border-green-100">
                            <h5 class="mb-0 text-emerald-900 fw-bold">
                                <i class="fas fa-chart-pie me-2 text-green-600"></i>Balance Transfer Stats
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="stats-grid">
                                
                                <div class="stat-item bg-emerald-50">
                                    <div class="stat-icon sent">
                                        <i class="fas fa-arrow-up text-white bg-gradient-to-br from-rose-500 to-pink-600"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value">₦{{ number_format($stats['total_sent'] ?? 0, 2) }}</div>
                                        <div class="stat-label text-green-600">Total Sent</div>
                                    </div>
                                </div>
                                <div class="stat-item bg-green-50">
                                    <div class="stat-icon received">
                                        <i class="fas fa-arrow-down text-white bg-gradient-to-br from-emerald-500 to-green-600"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value">₦{{ number_format($stats['total_received'] ?? 0, 2) }}</div>
                                        <div class="stat-label text-green-600">Total Received</div>
                                    </div>
                                </div>

                              
                               
                                <div class="stat-item bg-teal-50">
                                    <div class="stat-icon count">
                                        <i class="fas fa-exchange-alt text-white bg-gradient-to-br from-cyan-500 to-teal-600"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value">{{ $stats['sent_count'] ?? 0 }}</div>
                                        <div class="stat-label text-green-600">Transfers Sent</div>
                                    </div>
                                </div>
                                <div class="stat-item bg-lime-50">
                                    <div class="stat-icon count">
                                        <i class="fas fa-download text-white bg-gradient-to-br from-lime-500 to-green-500"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-value">{{ $stats['received_count'] ?? 0 }}</div>
                                        <div class="stat-label text-green-600">Received</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                
                <!-- Left Column: Transfer Interface -->
                <div class="col-lg-12">
                    <div class="card border-0 shadow-lg rounded-2xl overflow-hidden bg-white">
                        <!-- Balance Header -->
                        <div class="card-header bg-gradient-to-r from-emerald-600 to-green-600 border-0 py-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-success text-uppercase mb-1">Available Balance</h6>
                                    <h4 class="fw-bold mb-0 text-dark balance-display">
                                        ₦<span id="currentBalance">{{ number_format(auth()->user()->visa, 2) }}</span>
                                    </h4>
                                </div>
                                <div class="wallet-icon pulse">
                                    <i class="fas fa-wallet fa-3x text-white opacity-75"></i>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <!-- Step Progress -->
                            <div class="step-progress-wrapper mb-5">
                                <div class="progress-steps">
                                    <div class="step active" data-step="1">
                                        <div class="step-indicator">
                                            <span class="step-number">1</span>
                                            <span class="step-icon"><i class="fas fa-search"></i></span>
                                        </div>
                                        <span class="step-label">Find User</span>
                                    </div>
                                    <div class="step" data-step="2">
                                        <div class="step-indicator">
                                            <span class="step-number">2</span>
                                            <span class="step-icon"><i class="fas fa-user-check"></i></span>
                                        </div>
                                        <span class="step-label">Confirm</span>
                                    </div>
                                    <div class="step" data-step="3">
                                        <div class="step-indicator">
                                            <span class="step-number">3</span>
                                            <span class="step-icon"><i class="fas fa-paper-plane"></i></span>
                                        </div>
                                        <span class="step-label">Transfer</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 1: Find User -->
                            <div id="step1" class="step-content active">
                                <div class="text-center mb-4">
                                    <div class="search-illustration mb-3">
                                        <div class="search-icon-wrapper">
                                            <i class="fas fa-user-search fa-4x text-gradient-green"></i>
                                        </div>
                                    </div>
                                    <h3 class="fw-bold text-emerald-900 mb-2">Find Recipient</h3>
                                    <p class="text-green-600">Enter the username of the person you want to send money to</p>
                                </div>

                                <form id="verifyUserForm" class="needs-validation" novalidate>
                                    <div class="input-group input-group-lg mb-4 floating-input">
                                        <span class="input-group-text bg-white border-green-300 border-end-0">
                                            <i class="fas fa-at text-green-600"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control form-control-lg border-green-300 border-start-0 ps-0 shadow-none" 
                                               id="username" 
                                               name="username"
                                               placeholder="Enter username"
                                               required
                                               autocomplete="off"
                                               autofocus>
                                        <div class="floating-label text-green-600"></div>
                                        <button class="btn btn-success px-4 py-3" type="submit" id="verifyBtn">
                                            <span class="btn-content">
                                                <span id="verifyText">Find User</span>
                                                <span id="verifySpinner" class="spinner-border spinner-border-sm d-none ms-2"></span>
                                            </span>
                                            <i class="fas fa-arrow-right btn-icon ms-2"></i>
                                        </button>
                                    </div>
                                    <div class="form-text text-center text-green-500">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Enter the exact username of the recipient
                                    </div>
                                </form>
                            </div>

                            <!-- Step 2: User Details -->
                            <div id="step2" class="step-content">
                                <div class="text-center mb-4">
                                    <div class="user-avatar-wrapper mb-3">
                                        <div class="avatar-ring">
                                            <img id="receiverAvatar" src="" alt="" class="user-avatar shadow-lg">
                                        </div>
                                        <div class="verification-badge">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                    <h3 class="fw-bold text-emerald-900 mb-1" id="receiverName"></h3>
                                    <p class="text-green-600" id="receiverUsername"></p>
                                </div>

                                <div class="user-details-grid mb-4">
                                    <div class="detail-card bg-emerald-50">
                                        <div class="detail-icon bg-emerald-100">
                                            <i class="fas fa-envelope text-emerald-600"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label text-green-600">Email</div>
                                            <div class="detail-value text-emerald-900" id="receiverEmail"></div>
                                        </div>
                                    </div>
                                    <div class="detail-card bg-green-50">
                                        <div class="detail-icon bg-green-100">
                                            <i class="fas fa-phone text-green-600"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label text-green-600">Phone</div>
                                            <div class="detail-value text-emerald-900" id="receiverPhone"></div>
                                        </div>
                                    </div>
                                    <div class="detail-card bg-teal-50">
                                        <div class="detail-icon bg-teal-100">
                                            <i class="fas fa-calendar-alt text-teal-600"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label text-green-600">Member Since</div>
                                            <div class="detail-value text-emerald-900" id="receiverMemberSince"></div>
                                        </div>
                                    </div>
                                    <div class="detail-card bg-lime-50">
                                        <div class="detail-icon bg-lime-100">
                                            <i class="fas fa-shield-alt text-lime-600"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label text-green-600">Status</div>
                                            <div class="detail-value">
                                                <span class="badge bg-emerald-100 text-emerald-800" id="verificationStatus">Verified</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-success px-4" id="backToSearchBtn">
                                        <i class="fas fa-arrow-left me-2"></i>Back
                                    </button>
                                    <button type="button" class="btn btn-success px-4" id="proceedToAmountBtn">
                                        Continue <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Transfer Amount -->
                            <div id="step3" class="step-content">
                                <form id="transferForm">
                                    @csrf
                                    <input type="hidden" name="receiver_id" id="receiverId">
                                    
                                    <!-- Amount Section -->
                                    <div class="mb-5">
                                        <div class="text-center mb-4">
                                            <h3 class="fw-bold text-emerald-900 mb-2">Transfer Amount</h3>
                                            <p class="text-green-600">How much would you like to send?</p>
                                        </div>

                                        <!-- Amount Input -->
                                        <div class="amount-input-section mb-4">
                                            <div class="input-group input-group-lg amount-input-group bg-white border border-green-300 rounded-xl p-3">
                                                <span class="input-group-text bg-transparent border-0 currency-symbol">
                                                    <i class="fas fa-naira-sign fa-2x text-green-600"></i>
                                                </span>
                                                <input type="number" 
                                                       class="form-control form-control-lg border-0 text-center amount-display fw-bold" 
                                                       id="amount" 
                                                       name="amount"
                                                       step="100"
                                                       min="100"
                                                       max="{{ auth()->user()->visa }}"
                                                       value="1000"
                                                       required>
                                            </div>
                                            <div class="amount-range-wrapper mt-4">
                                                <input type="range" 
                                                       class="form-range custom-range" 
                                                       id="amountSlider"
                                                       min="500" 
                                                       max="{{ auth()->user()->visa }}" 
                                                       step="100"
                                                       value="100.00">
                                                <div class="range-labels d-flex justify-content-between mt-2">
                                                    <small class="text-green-500">₦100.00</small>
                                                    <small class="text-green-500">₦{{ number_format(auth()->user()->visa, 2) }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Quick Amounts -->
                                        <div class="quick-amount-section mb-4">
                                            <label class="form-label mb-3 text-emerald-800 fw-semibold">Quick Select</label>
                                            <div class="quick-amount-buttons d-flex flex-wrap gap-2">
                                                <button type="button" class="btn btn-outline-success btn-pill quick-amount" data-amount="1000">₦1000</button>
                                                <button type="button" class="btn btn-outline-success btn-pill quick-amount" data-amount="5000">₦5,000</button>
                                                <button type="button" class="btn btn-outline-success btn-pill quick-amount" data-amount="10000">₦10,000</button>
                                                <button type="button" class="btn btn-outline-success btn-pill quick-amount" data-amount="20000">₦20,000</button>
                                                <button type="button" class="btn btn-outline-success btn-pill quick-amount" data-amount="{{ auth()->user()->visa }}">All</button>
                                            </div>
                                        </div>

                                        <!-- Notes -->
                                        <div class="mb-4">
                                            <label class="form-label fw-semibold text-emerald-800">
                                                <i class="fas fa-comment-dots me-2 text-green-600"></i>Add a Personal Note
                                            </label>
                                            <textarea class="form-control border-green-300 shadow-sm" 
                                                      id="notes" 
                                                      name="notes" 
                                                      rows="3" 
                                                      placeholder="Write a message to the recipient (optional)"></textarea>
                                            <div class="form-text text-green-500">
                                                <i class="fas fa-lightbulb me-1"></i>
                                                This note will be visible to the recipient
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Transfer Summary -->
                                    <div class="summary-card bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-4">
                                        <h5 class="fw-bold mb-3 text-emerald-900">
                                            <i class="fas fa-receipt me-2 text-green-600"></i>Transfer Summary
                                        </h5>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="summary-item">
                                                    <span class="summary-label text-green-700">Recipient:</span>
                                                    <span class="summary-value fw-semibold text-emerald-900" id="summaryReceiver"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="summary-item">
                                                    <span class="summary-label text-green-700">Amount:</span>
                                                    <span class="summary-value fw-semibold text-emerald-900" id="summaryAmount">₦1000.00</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="summary-item">
                                                    <span class="summary-label text-green-700">Transaction Fee:</span>
                                                    <span class="summary-value fw-semibold text-emerald-800">
                                                        <i class="fas fa-check-circle text-green-500 me-1"></i>FREE
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="summary-item">
                                                    <span class="summary-label text-green-700">Total:</span>
                                                    <span class="summary-value fw-bold fs-5 text-green-600" id="summaryTotal">₦1000.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-outline-success px-4" id="backToDetailsBtn">
                                            <i class="fas fa-arrow-left me-2"></i>Back
                                        </button>
                                        <button type="submit" class="btn btn-success px-4" id="transferBtn">
                                            <span class="btn-content">
                                                <span id="transferText">
                                                    <i class="fas fa-paper-plane me-2"></i>Confirm Transfer
                                                </span>
                                                <span id="transferSpinner" class="spinner-border spinner-border-sm d-none ms-2"></span>
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Right Column: Stats & History -->
                <div class="col-lg-12">
                
                    <!-- Recent Transfers -->
                    <div class="card border-0 shadow-sm rounded-xl mb-4 bg-white">
                        <div class="card-header bg-white border-bottom border-green-100 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-emerald-900 fw-bold">
                                <i class="fas fa-history me-2 text-green-600"></i>Recent Activity
                            </h5>
                            <a href="{{ route('user.btransfer.history') }}" class="btn btn-sm btn-outline-success">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="transfers-list">
                                @forelse($recentTransfers as $transfer)
                                <div class="transfer-item" data-type="{{ $transfer->sender_id == auth()->id() ? 'sent' : 'received' }}">
                                    <div class="transfer-icon">
                                        @if($transfer->sender_id == auth()->id())
                                            <div class="icon-wrapper sent">
                                                <i class="fas fa-arrow-up"></i>
                                            </div>
                                        @else
                                            <div class="icon-wrapper received">
                                                <i class="fas fa-arrow-down"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="transfer-details">
                                        <div class="transfer-info">
                                            <div class="transfer-user text-emerald-900 fw-semibold">
                                                {{ $transfer->sender_id == auth()->id() ? 'To: ' . $transfer->receiver->fullname : 'From: ' . $transfer->sender->fullname }}
                                            </div>
                                            <div class="transfer-time text-green-500">
                                                {{ $transfer->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                        <div class="transfer-amount {{ $transfer->sender_id == auth()->id() ? 'sent' : 'received' }}">
                                            {{ $transfer->sender_id == auth()->id() ? '-' : '+' }}₦ {{ number_format($transfer->amount, 2) }}
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="empty-state text-center py-4">
                                    <div class="empty-icon mb-3">
                                        <i class="fas fa-exchange-alt fa-3x text-green-200"></i>
                                    </div>
                                    <p class="text-green-600 mb-0">No transfers yet</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <!-- Security Features -->
                    <!-- 

                    <div class="card border-0 shadow-sm rounded-xl bg-white">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-emerald-900">
                                <i class="fas fa-shield-alt me-2 text-green-600"></i>Secure & Fast
                            </h6>
                            <div class="security-features">
                                <div class="feature">
                                    <i class="fas fa-lock text-emerald-500 me-2"></i>
                                    <span class="text-green-700">End-to-end Encryption</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-bolt text-amber-500 me-2"></i>
                                    <span class="text-green-700">Instant Processing</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-check-circle text-green-500 me-2"></i>
                                    <span class="text-green-700">Verified Users Only</span>
                                </div>
                                <div class="feature">
                                    <i class="fas fa-leaf text-lime-500 me-2"></i>
                                    <span class="text-green-700">Zero Transaction Fees</span>
                                </div>
                            </div>
                        </div>
                    </div> 
                    -->
                </div>
            </div>
        </div>
    </div>


</div>
@endsection
@push('modal')
<!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-xl">
                <div class="modal-body text-center p-5">
                    <div class="success-animation mb-4">
                        <div class="success-checkmark">
                            <div class="check-icon">
                                <span class="icon-line line-tip"></span>
                                <span class="icon-line line-long"></span>
                                <div class="icon-circle"></div>
                                <div class="icon-fix"></div>
                            </div>
                        </div>
                    </div>
                    <h4 class="fw-bold text-emerald-900 mb-3">Success!</h4>
                    <p class="text-green-600 mb-4" id="successMessage"></p>
                    <div class="transaction-info mb-4">
                        <div class="info-item mb-2">
                            <span class="info-label text-green-600">Transaction ID:</span>
                            <span class="info-value fw-semibold text-emerald-900" id="transactionId"></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label text-green-600">New Visa Balance:</span>
                            <span class="info-value fw-bold text-success" id="newBalance"></span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal" id="newTransferBtn">
                        <i class="fas fa-redo me-2"></i>Make Another Transfer
                    </button>
                </div>
            </div>
        </div>
    </div>
@endpush
@push('style')
<style>
    /* Green & White Theme */
    :root {
        --emerald-50: #ecfdf5;
        --emerald-100: #d1fae5;
        --emerald-200: #a7f3d0;
        --emerald-300: #6ee7b7;
        --emerald-400: #34d399;
        --emerald-500: #10b981;
        --emerald-600: #059669;
        --emerald-700: #047857;
        --emerald-800: #065f46;
        --emerald-900: #064e3b;
        
        --green-50: #f0fdf4;
        --green-100: #dcfce7;
        --green-200: #bbf7d0;
        --green-300: #86efac;
        --green-400: #4ade80;
        --green-500: #22c55e;
        --green-600: #16a34a;
        --green-700: #15803d;
        --green-800: #166534;
        --green-900: #14532d;
        
        --teal-50: #f0fdfa;
        --teal-100: #ccfbf1;
        --teal-500: #14b8a6;
        --teal-600: #0d9488;
        
        --lime-50: #f7fee7;
        --lime-100: #ecfccb;
        --lime-500: #84cc16;
        --lime-600: #65a30d;
    }

    /* Background Colors */
    .bg-emerald-50 { background-color: var(--emerald-50) !important; }
    .bg-emerald-100 { background-color: var(--emerald-100) !important; }
    .bg-emerald-500 { background-color: var(--emerald-500) !important; }
    .bg-emerald-600 { background-color: var(--emerald-600) !important; }

    .bg-green-50 { background-color: var(--green-50) !important; }
    .bg-green-100 { background-color: var(--green-100) !important; }
    .bg-green-500 { background-color: var(--green-500) !important; }
    .bg-green-600 { background-color: var(--green-600) !important; }

    .bg-teal-50 { background-color: var(--teal-50) !important; }
    .bg-teal-100 { background-color: var(--teal-100) !important; }

    .bg-lime-50 { background-color: var(--lime-50) !important; }
    .bg-lime-100 { background-color: var(--lime-100) !important; }

    /* Text Colors */
    .text-emerald-50 { color: var(--emerald-50); }
    .text-emerald-100 { color: var(--emerald-100); }
    .text-emerald-500 { color: var(--emerald-500); }
    .text-emerald-600 { color: var(--emerald-600); }
    .text-emerald-700 { color: var(--emerald-700); }
    .text-emerald-800 { color: var(--emerald-800); }
    .text-emerald-900 { color: var(--emerald-900); }

    .text-green-50 { color: var(--green-50); }
    .text-green-100 { color: var(--green-100); }
    .text-green-500 { color: var(--green-500); }
    .text-green-600 { color: var(--green-600); }
    .text-green-700 { color: var(--green-700); }
    .text-green-800 { color: var(--green-800); }
    .text-green-900 { color: var(--green-900); }

    .text-teal-500 { color: var(--teal-500); }
    .text-teal-600 { color: var(--teal-600); }

    .text-lime-500 { color: var(--lime-500); }
    .text-lime-600 { color: var(--lime-600); }

    /* Borders */
    .border-green-100 { border-color: var(--green-100) !important; }
    .border-green-200 { border-color: var(--green-200) !important; }
    .border-green-300 { border-color: var(--green-300) !important; }

    .border-emerald-200 { border-color: var(--emerald-200) !important; }

    /* Floating Leaves Background */
    .floating-leaves {
        position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .leaf {
        position: absolute;
        background: var(--emerald-100);
        border-radius: 50% 0 50% 50%;
        transform: rotate(45deg);
        opacity: 0.3;
        animation: floatLeaf 25s infinite linear;
    }

    .leaf-1 {
        width: 80px;
        height: 80px;
        top: 10%;
        left: 5%;
        background: var(--emerald-200);
        animation-duration: 30s;
        animation-delay: 0s;
    }

    .leaf-2 {
        width: 60px;
        height: 60px;
        top: 20%;
        right: 10%;
        background: var(--green-200);
        animation-duration: 25s;
        animation-delay: 5s;
    }

    .leaf-3 {
        width: 100px;
        height: 100px;
        bottom: 15%;
        left: 15%;
        background: var(--teal-100);
        animation-duration: 35s;
        animation-delay: 10s;
    }

    .leaf-4 {
        width: 70px;
        height: 70px;
        bottom: 25%;
        right: 20%;
        background: var(--lime-100);
        animation-duration: 28s;
        animation-delay: 15s;
    }

    .leaf-5 {
        width: 90px;
        height: 90px;
        top: 60%;
        left: 20%;
        background: var(--emerald-100);
        animation-duration: 32s;
        animation-delay: 20s;
    }

    @keyframes floatLeaf {
        0% { 
            transform: translateY(0) translateX(0) rotate(45deg) scale(1);
            opacity: 0.3;
        }
        25% { 
            transform: translateY(-100px) translateX(100px) rotate(135deg) scale(1.1);
            opacity: 0.4;
        }
        50% { 
            transform: translateY(-50px) translateX(-50px) rotate(225deg) scale(0.9);
            opacity: 0.3;
        }
        75% { 
            transform: translateY(100px) translateX(-100px) rotate(315deg) scale(1.05);
            opacity: 0.4;
        }
        100% { 
            transform: translateY(0) translateX(0) rotate(405deg) scale(1);
            opacity: 0.3;
        }
    }

    /* Header Icon Animation */
    .header-icon {
        position: relative;
        display: inline-block;
    }

    .icon-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .icon-ring {
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        border: 2px solid var(--emerald-200);
        border-radius: 50%;
        animation: pulseRing 2s infinite;
    }

    @keyframes pulseRing {
        0% { 
            transform: scale(1);
            opacity: 0.8;
        }
        50% { 
            transform: scale(1.1);
            opacity: 0.4;
        }
        100% { 
            transform: scale(1);
            opacity: 0.8;
        }
    }

    /* Animated Text */
    .animate-character-green {
        background-image: linear-gradient(
            -225deg,
            var(--emerald-500) 0%,
            var(--green-500) 29%,
            var(--teal-500) 67%,
            var(--lime-500) 100%
        );
        background-size: 200% auto;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: textShine 3s ease-in-out infinite alternate;
    }

    @keyframes textShine {
        to {
            background-position: 200% center;
        }
    }

    .text-gradient-green {
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Cards */
    .card {
        border: 1px solid var(--green-100);
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(6, 95, 70, 0.1) !important;
    }

    .rounded-2xl {
        border-radius: 20px !important;
    }

    /* Step Progress */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 0 40px;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 2;
    }

    .step-indicator {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--green-200);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.3s ease;
    }

    .step.active .step-indicator {
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        border-color: transparent;
        transform: scale(1.1);
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
    }

    .step-number {
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--emerald-700);
    }

    .step.active .step-number {
        color: white;
    }

    .step-icon {
        position: absolute;
        font-size: 1.2rem;
        color: var(--green-600);
    }

    .step.active .step-icon {
        color: white;
    }

    .step-label {
        margin-top: 10px;
        color: var(--green-600);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .step.active .step-label {
        color: var(--emerald-700);
        font-weight: 600;
    }

    .progress-bar {
        position: absolute;
        top: 35px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--green-100);
        z-index: 1;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        width: 0%;
        transition: width 0.5s ease;
    }

    /* User Avatar */
    .user-avatar-wrapper {
        position: relative;
        display: inline-block;
    }

    .avatar-ring {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        padding: 6px;
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        animation: ringRotate 3s linear infinite;
    }

    .user-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    @keyframes ringRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .verification-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        width: 30px;
        height: 30px;
        background: var(--emerald-500);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    /* User Details Grid */
    .user-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .detail-card {
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .detail-card:hover {
        transform: translateY(-3px);
        border-color: var(--green-200);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .detail-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
    }

    .detail-label {
        font-size: 0.8rem;
        color: var(--green-600);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 600;
    }

    /* Amount Input */
    .amount-input-group {
        background: white;
        transition: all 0.3s ease;
    }

    .amount-input-group:focus-within {
        border-color: var(--emerald-500) !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .amount-display {
        font-size: 3rem;
        background: transparent;
        color: var(--emerald-900);
    }

    .amount-display:focus {
        box-shadow: none;
    }

    .currency-symbol {
        font-size: 2rem;
        width: 60px;
    }

    .custom-range {
        height: 8px;
        background: var(--green-100);
        border-radius: 4px;
    }

    .custom-range::-webkit-slider-thumb {
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .custom-range::-moz-range-thumb {
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    /* Quick Amount Buttons */
    .btn-pill {
        border-radius: 25px;
        padding: 8px 20px;
        transition: all 0.3s ease;
        border-width: 2px;
    }

    .btn-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.2);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 5px;
    }

    .stat-item {
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        border: 1px solid transparent;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-2px);
        border-color: var(--green-200);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
    }

    .stat-content {
        flex: 1;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--emerald-900);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--green-600);
        margin-top: 5px;
    }

    /* Transfers List */
    .transfers-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .transfer-item {
        padding: 15px;
        border-bottom: 1px solid var(--green-50);
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .transfer-item:hover {
        background: var(--emerald-50);
    }

    .transfer-item:last-child {
        border-bottom: none;
    }

    .icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .icon-wrapper.sent {
        background: linear-gradient(135deg, #fecaca, #fca5a5);
        color: #dc2626;
    }

    .icon-wrapper.received {
        background: linear-gradient(135deg, #bbf7d0, #86efac);
        color: #16a34a;
    }

    .transfer-user {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .transfer-time {
        font-size: 0.8rem;
    }

    .transfer-amount {
        margin-left: auto;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .transfer-amount.sent {
        color: #dc2626;
    }

    .transfer-amount.received {
        color: #16a34a;
    }

    /* Security Features */
    .security-features {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .feature {
        display: flex;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--green-50);
    }

    .feature:last-child {
        border-bottom: none;
    }

    .feature i {
        font-size: 1rem;
        width: 24px;
    }

    /* Summary Card */
    .summary-item {
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .summary-label {
        color: var(--green-600);
        font-size: 0.9rem;
    }

    .summary-value {
        font-weight: 600;
        color: var(--emerald-900);
    }

    /* Success Animation */
    .success-animation {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto;
    }

    .check-icon {
        width: 80px;
        height: 80px;
        position: relative;
        border-radius: 50%;
        box-sizing: content-box;
        border: 4px solid var(--emerald-500);
        margin: 0 auto;
    }

    .icon-line {
        height: 5px;
        background-color: var(--emerald-500);
        display: block;
        border-radius: 2px;
        position: absolute;
        z-index: 10;
    }

    .icon-line.line-tip {
        top: 46px;
        left: 14px;
        width: 25px;
        transform: rotate(45deg);
        animation: icon-line-tip 0.75s;
    }

    .icon-line.line-long {
        top: 38px;
        right: 8px;
        width: 47px;
        transform: rotate(-45deg);
        animation: icon-line-long 0.75s;
    }

    .icon-circle {
        top: -4px;
        left: -4px;
        z-index: 10;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        position: absolute;
        box-sizing: content-box;
        border: 4px solid rgba(16, 185, 129, 0.5);
    }

    .icon-fix {
        top: 8px;
        width: 5px;
        left: 26px;
        z-index: 1;
        height: 85px;
        position: absolute;
        transform: rotate(-45deg);
        background-color: transparent;
    }

    @keyframes rotate-circle {
        0% { transform: rotate(-45deg); }
        5% { transform: rotate(-45deg); }
        12% { transform: rotate(-405deg); }
        100% { transform: rotate(-405deg); }
    }

    @keyframes icon-line-tip {
        0% { width: 0; left: 1px; top: 19px; }
        54% { width: 0; left: 1px; top: 19px; }
        70% { width: 50px; left: -8px; top: 37px; }
        84% { width: 17px; left: 21px; top: 48px; }
        100% { width: 25px; left: 14px; top: 45px; }
    }

    @keyframes icon-line-long {
        0% { width: 0; right: 46px; top: 54px; }
        65% { width: 0; right: 46px; top: 54px; }
        84% { width: 55px; right: 0px; top: 35px; }
        100% { width: 47px; right: 8px; top: 38px; }
    }

    /* Pulse Animation */
    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Custom Scrollbar */
    .transfers-list::-webkit-scrollbar {
        width: 6px;
    }

    .transfers-list::-webkit-scrollbar-track {
        background: var(--emerald-50);
        border-radius: 3px;
    }

    .transfers-list::-webkit-scrollbar-thumb {
        background: var(--emerald-300);
        border-radius: 3px;
    }

    .transfers-list::-webkit-scrollbar-thumb:hover {
        background: var(--emerald-400);
    }

    /* Form Controls */
    .form-control:focus {
        border-color: var(--emerald-500);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .btn-success {
        background: linear-gradient(135deg, var(--emerald-500), var(--green-500));
        border: none;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, var(--emerald-600), var(--green-600));
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-outline-success {
        border-color: var(--emerald-500);
        color: var(--emerald-600);
    }

    .btn-outline-success:hover {
        background: var(--emerald-500);
        border-color: var(--emerald-500);
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .progress-steps {
            margin: 0 20px;
        }
        
        .step-indicator {
            width: 50px;
            height: 50px;
        }
        
        .user-details-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-amount-buttons {
            flex-direction: column;
        }
        
        .amount-display {
            font-size: 2rem;
        }
        
        .header-icon .icon-circle {
            width: 80px;
            height: 80px;
        }
    }
</style>
@endpush

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const steps = document.querySelectorAll('.step');
    const progressFill = document.querySelector('.progress-fill');
    const verifyForm = document.getElementById('verifyUserForm');
    const transferForm = document.getElementById('transferForm');
    const usernameInput = document.getElementById('username');
    const amountInput = document.getElementById('amount');
    const amountSlider = document.getElementById('amountSlider');
    const quickAmountBtns = document.querySelectorAll('.quick-amount');
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));

    // Update step progress
    function updateStep(stepNumber) {
        // Update active step
        steps.forEach(step => {
            step.classList.remove('active');
            if (parseInt(step.dataset.step) <= stepNumber) {
                step.classList.add('active');
            }
        });

        // Update progress bar
        const progressPercent = ((stepNumber - 1) / (steps.length - 1)) * 100;
        progressFill.style.width = `${progressPercent}%`;

        // Show/hide step content
        [step1, step2, step3].forEach((step, index) => {
            if (index + 1 === stepNumber) {
                step.classList.add('active');
                step.style.opacity = '0';
                step.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    step.style.opacity = '1';
                    step.style.transform = 'translateY(0)';
                    step.style.transition = 'all 0.5s ease';
                }, 10);
            } else {
                step.classList.remove('active');
            }
        });
    }

    // Step 1: Find User
    verifyForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = usernameInput.value.trim();
        if (!username) return;
        
        const verifyBtn = document.getElementById('verifyBtn');
        const verifyText = document.getElementById('verifyText');
        const verifySpinner = document.getElementById('verifySpinner');
        
        verifyText.classList.add('d-none');
        verifySpinner.classList.remove('d-none');
        verifyBtn.disabled = true;
        
        try {
            const response = await fetch('{{ route("user.btransfer.verify.user") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ username })
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Update receiver details
                document.getElementById('receiverId').value = data.user.id;
                document.getElementById('receiverName').textContent = data.user.name;
                document.getElementById('receiverUsername').textContent = `@${data.user.username}`;
                document.getElementById('receiverEmail').textContent = data.user.email;
                document.getElementById('receiverPhone').textContent = data.user.phone || 'Not provided';
                document.getElementById('receiverMemberSince').textContent = data.user.member_since;
                document.getElementById('receiverAvatar').src = data.user.avatar;
                document.getElementById('verificationStatus').textContent = data.user.status ? 'Verified' : 'Not Verified';
                document.getElementById('summaryReceiver').textContent = data.user.name;
                
                // Update to step 2
                updateStep(2);
            } else {
                showToast('error', data.message || 'User not found');
            }
        } catch (error) {
            showToast('error', 'Network error. Please try again.');
        } finally {
            verifyText.classList.remove('d-none');
            verifySpinner.classList.add('d-none');
            verifyBtn.disabled = false;
        }
    });

    // Back to search
    document.getElementById('backToSearchBtn').addEventListener('click', function() {
        updateStep(1);
        usernameInput.focus();
    });

    // Proceed to amount
    document.getElementById('proceedToAmountBtn').addEventListener('click', function() {
        updateStep(3);
        updateSummary();
    });

    // Back to details
    document.getElementById('backToDetailsBtn').addEventListener('click', function() {
        updateStep(2);
    });

    // Amount input and slider sync
    amountInput.addEventListener('input', function() {
        amountSlider.value = this.value;
        updateSummary();
    });

    amountSlider.addEventListener('input', function() {
        amountInput.value = parseFloat(this.value).toFixed(2);
        updateSummary();
    });

    // Quick amount buttons
    quickAmountBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = this.dataset.amount === '{{ auth()->user()->visa }}' 
                ? '{{ auth()->user()->visa }}' 
                : parseFloat(this.dataset.amount);
            
            amountInput.value = amount;
            amountSlider.value = amount;
            updateSummary();
            
            // Animate button
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Update summary
    function updateSummary() {
        const amount = parseFloat(amountInput.value) || 0;
        document.getElementById('summaryAmount').textContent = `₦${amount.toFixed(2)}`;
        document.getElementById('summaryTotal').textContent = `₦${amount.toFixed(2)}`;
    }

    // Transfer form submission
    transferForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const amount = parseFloat(amountInput.value);
        const balance = parseFloat('{{ auth()->user()->visa }}');
        
        if (amount > balance) {
            showToast('error', 'Insufficient visa!');
            return;
        }
        
        if (amount <= 0) {
            showToast('error', 'Please enter a valid amount');
            return;
        }
        
        const transferBtn = document.getElementById('transferBtn');
        const transferText = document.getElementById('transferText');
        const transferSpinner = document.getElementById('transferSpinner');
        
        transferText.classList.add('d-none');
        transferSpinner.classList.remove('d-none');
        transferBtn.disabled = true;
        
        try {
            const formData = new FormData(this);
            const response = await fetch('{{ route("user.btransfer.process") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Show success modal
                document.getElementById('successMessage').textContent = data.message;
                document.getElementById('transactionId').textContent = data.data.trx;
                document.getElementById('newBalance').textContent = `₦${data.data.new_balance}`;
                
                // Update balance display
                document.getElementById('currentBalance').textContent = data.data.new_balance;
                
                successModal.show();
                
                // Reset form
                transferForm.reset();
                updateStep(1);
                usernameInput.value = '';
                amountInput.value = '100.00';
                amountSlider.value = '100.00';
                updateSummary();
            } else {
                showToast('error', data.message);
            }
        } catch (error) {
            showToast('error', 'Transfer failed. Please try again.');
        } finally {
            transferText.classList.remove('d-none');
            transferSpinner.classList.add('d-none');
            transferBtn.disabled = false;
        }
    });

    // New transfer button in modal
    document.getElementById('newTransferBtn').addEventListener('click', function() {
        updateStep(1);
        usernameInput.focus();
    });

    // Toast notification
    function showToast(type, message) {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type == 'success' ? 'success' : 'danger'} border-0 position-fixed`;
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type == 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }

    // Initialize with step 1
    updateStep(1);
});
</script>
@endpush