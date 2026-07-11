@extends($activeTemplate . 'layouts.' . $layout)
@section('content')

<div class="{{ auth()->check() ? '' : 'padding-top padding-bottom' }}">
<div class="container">

{{-- Ticket Banner --}}
<div class="nutry-ticket-banner">
    <div>
        @php echo $myTicket->statusBadge; @endphp
        <p class="nutry-ticket-subject mt-2">
            <span class="nutry-badge nutry-badge--dark me-2">#{{ $myTicket->ticket }}</span>
            {{ $myTicket->subject }}
        </p>
        <div class="nutry-ticket-meta">
            @if($myTicket->priority == Status::PRIORITY_LOW)
                <span class="nutry-badge nutry-badge--dark">Low Priority</span>
            @elseif($myTicket->priority == Status::PRIORITY_MEDIUM)
                <span class="nutry-badge nutry-badge--warning">Medium Priority</span>
            @elseif($myTicket->priority == Status::PRIORITY_HIGH)
                <span class="nutry-badge nutry-badge--danger">High Priority</span>
            @endif
        </div>
    </div>
    <div class="d-flex gap-2 align-items-flex-start flex-wrap mt-2">
        <a href="{{ route('ticket.index') }}" class="nutry-btn nutry-btn--secondary nutry-btn--sm">
            <i class="las la-list"></i> All Tickets
        </a>
        @if($myTicket->status != Status::TICKET_CLOSE && $myTicket->user)
            <button class="nutry-btn nutry-btn--danger nutry-btn--sm confirmationBtn"
                data-question="@lang('Are you sure to close this ticket?')"
                data-action="{{ route('ticket.close', $myTicket->id) }}" type="button">
                <i class="las la-times-circle"></i> Close Ticket
            </button>
        @endif
    </div>
</div>

{{-- Reply Form --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-reply"></i></div>
            <div>
                <p class="nutry-card-title">Reply to Ticket</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        <form class="disableSubmission" method="post"
            action="{{ route('ticket.reply', $myTicket->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="nutry-form-group">
                <textarea class="nutry-form-control" name="message" rows="4" required
                    placeholder="Type your reply…">{{ old('message') }}</textarea>
            </div>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <button class="nutry-btn nutry-btn--secondary addAttachment" type="button">
                        <i class="fas fa-paperclip"></i> Add Attachment
                    </button>
                    <p class="nutry-form-hint mt-1">Max 5 files • {{ convertToReadableSize(ini_get('upload_max_filesize')) }} each • jpg, jpeg, png, pdf, doc, docx</p>
                    <div class="row g-2 mt-1 fileUploadsContainer"></div>
                </div>
                <button class="nutry-btn nutry-btn--primary" type="submit" style="padding:11px 24px">
                    <i class="las la-reply"></i> Send Reply
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Messages Thread --}}
<div class="nutry-card">
    <div class="nutry-card-header">
        <div class="nutry-card-header-left">
            <div class="nutry-card-header-icon"><i class="las la-comments"></i></div>
            <div>
                <p class="nutry-card-title">Conversation</p>
            </div>
        </div>
    </div>
    <div class="nutry-card-body">
        @forelse($messages as $message)
            @if($message->admin_id == 0)
                {{-- User message --}}
                <div class="nutry-chat-msg mb-4">
                    <div class="nutry-chat-avt"><i class="las la-user"></i></div>
                    <div style="flex:1">
                        <div class="nutry-chat-bubble">
                            <p class="nutry-chat-name">{{ $message->ticket->name }}</p>
                            <p class="nutry-chat-text">{{ $message->message }}</p>
                            @if($message->attachments->count() > 0)
                                <div class="nutry-chat-attachments">
                                    @foreach($message->attachments as $k => $image)
                                        <a class="nutry-chat-attach-link" href="{{ route('ticket.download', encrypt($image->id)) }}">
                                            <i class="fa-regular fa-file"></i> Attachment {{ ++$k }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <p class="nutry-chat-time ms-2">{{ showDateTime($message->created_at, 'l, dS F Y @ h:i a') }}</p>
                    </div>
                </div>
            @else
                {{-- Admin reply --}}
                <div class="nutry-chat-msg nutry-chat-msg--admin mb-4">
                    <div class="nutry-chat-avt"><i class="las la-headset"></i></div>
                    <div style="flex:1">
                        <div class="nutry-chat-bubble">
                            <p class="nutry-chat-name">{{ $message->admin->name }} <span class="nutry-badge nutry-badge--primary ms-1" style="font-size:10px">Staff</span></p>
                            <p class="nutry-chat-text">{{ $message->message }}</p>
                            @if($message->attachments->count() > 0)
                                <div class="nutry-chat-attachments">
                                    @foreach($message->attachments as $k => $image)
                                        <a class="nutry-chat-attach-link" href="{{ route('ticket.download', encrypt($image->id)) }}">
                                            <i class="fa-regular fa-file"></i> Attachment {{ ++$k }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <p class="nutry-chat-time" style="text-align:right;margin-right:8px">{{ showDateTime($message->created_at, 'l, dS F Y @ h:i a') }}</p>
                    </div>
                </div>
            @endif
        @empty
            <div class="nutry-empty">
                <div class="nutry-empty-icon"><i class="las la-comment-slash"></i></div>
                <p class="nutry-empty-title">No replies yet</p>
                <p class="nutry-empty-sub">Be the first to add a message to this ticket.</p>
            </div>
        @endforelse
    </div>
</div>

</div>
</div>

@endsection

@push('modal')
    <x-confirmation-modal base="true"/>
@endpush

@push('script')
<script>
(function($){
    "use strict";
    var fileAdded = 0;
    $('.addAttachment').on('click', function() {
        fileAdded++;
        if (fileAdded == 5) $(this).attr('disabled', true);
        $(".fileUploadsContainer").append(`
            <div class="col-lg-4 col-md-6 removeFileInput">
                <div class="nutry-input-group">
                    <input type="file" name="attachments[]" class="nutry-form-control"
                        accept=".jpeg,.jpg,.png,.pdf,.doc,.docx" required
                        style="border:none;background:transparent">
                    <button type="button" class="nutry-input-group-btn removeFile" style="color:#dc2626">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
    });
    $(document).on('click', '.removeFile', function() {
        $('.addAttachment').removeAttr('disabled');
        fileAdded--;
        $(this).closest('.removeFileInput').remove();
    });
})(jQuery);
</script>
@endpush
