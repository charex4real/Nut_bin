@extends($activeTemplate . 'layouts.master')
@section('content')

<div class="nutry-page-header">
    <div>
        <h1 class="nutry-page-title"><i class="las la-plus-circle me-2" style="color:#198754"></i>Open New Ticket</h1>
        <p class="nutry-page-subtitle">Describe your issue and our team will respond shortly</p>
    </div>
    <div class="nutry-page-actions">
        <a href="{{ route('ticket.index') }}" class="nutry-btn nutry-btn--secondary">
            <i class="las la-list"></i> My Tickets
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="nutry-card">
            <div class="nutry-card-header">
                <div class="nutry-card-header-left">
                    <div class="nutry-card-header-icon"><i class="las la-edit"></i></div>
                    <div>
                        <p class="nutry-card-title">New Support Ticket</p>
                        <p class="nutry-card-subtitle">Be specific — it helps us respond faster</p>
                    </div>
                </div>
            </div>
            <div class="nutry-card-body">
                <form action="{{ route('ticket.store') }}" class="disableSubmission" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="nutry-form-group">
                                <label class="nutry-form-label">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    class="nutry-form-control" required placeholder="Brief description of your issue">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="nutry-form-group">
                                <label class="nutry-form-label">Priority</label>
                                <select name="priority" class="nutry-form-control select2"
                                    data-minimum-results-for-search="-1" required>
                                    <option value="3">High</option>
                                    <option value="2">Medium</option>
                                    <option value="1">Low</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="nutry-form-group">
                                <label class="nutry-form-label">Message</label>
                                <textarea name="message" id="inputMessage" rows="6"
                                    class="nutry-form-control" required
                                    placeholder="Describe your issue in detail…">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <button type="button" class="nutry-btn nutry-btn--secondary addAttachment">
                                    <i class="fas fa-paperclip"></i> Add Attachment
                                </button>
                                <span class="nutry-form-hint">Max 5 files • {{ convertToReadableSize(ini_get('upload_max_filesize')) }} each • jpg, jpeg, png, pdf, doc, docx</span>
                            </div>
                            <div class="row g-2 mt-2 fileUploadsContainer"></div>
                        </div>
                        <div class="col-12 mt-2">
                            <button class="nutry-btn nutry-btn--primary" type="submit" style="padding:12px 28px">
                                <i class="las la-paper-plane"></i> Submit Ticket
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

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
