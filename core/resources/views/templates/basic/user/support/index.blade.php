@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-headset me-2" style="color:#198754"></i>Support Tickets</h1>
        <p class="nutry-page-subtitle">Track and manage your support requests</p>
    </div>
    <div class="nutry-page-actions">
        <a class="nutry-btn nutry-btn--primary" href="{{ route('ticket.open') }}">
            <i class="las la-plus-circle"></i> New Ticket
        </a>
    </div>
</div>

<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-ticket-alt"></i></div>
            <div>
                <p class="nutry-card-title">My Tickets</p>
                <p class="nutry-card-subtitle">Subject • Priority • Status</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body--p0">
        <div class="nutry-table-wrap">
            <table class="nutry-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Last Reply</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supports as $support)
                        <tr>
                            <td>
                                <a href="{{ route('ticket.view', $support->ticket) }}" class="ntbl-primary" style="text-decoration:none">
                                    <span class="nutry-badge nutry-badge--dark" style="margin-right:6px">#{{ $support->ticket }}</span>
                                    {{ __($support->subject) }}
                                </a>
                            </td>
                            <td>@php echo $support->statusBadge; @endphp</td>
                            <td>
                                @if($support->priority == Status::PRIORITY_LOW)
                                    <span class="nutry-badge nutry-badge--dark">Low</span>
                                @elseif($support->priority == Status::PRIORITY_MEDIUM)
                                    <span class="nutry-badge nutry-badge--warning">Medium</span>
                                @elseif($support->priority == Status::PRIORITY_HIGH)
                                    <span class="nutry-badge nutry-badge--danger">High</span>
                                @endif
                            </td>
                            <td><span class="ntbl-meta" style="font-size:13px">{{ diffForHumans($support->last_reply) }}</span></td>
                            <td>
                                <a class="nutry-btn nutry-btn--secondary nutry-btn--sm" href="{{ route('ticket.view', $support->ticket) }}">
                                    <i class="las la-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="100%">
                                <div class="nutry-empty">
                                    <div class="nutry-empty-icon"><i class="las la-ticket-alt"></i></div>
                                    <p class="nutry-empty-title">No Tickets Yet</p>
                                    <p class="nutry-empty-sub">{{ __($emptyMessage) }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($supports->hasPages())
    <div class="mt-3">{{ paginateLinks($supports) }}</div>
@endif

@endsection
