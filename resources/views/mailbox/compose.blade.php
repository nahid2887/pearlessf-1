@extends('admin.admin_dashboard')
@section('title', 'Compose Email')

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center" style="padding: 10px 0;">
                <h1 class="m-0" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fas fa-pen text-primary mr-2"></i> Compose New Message
                </h1>
                <a href="{{ route('mailbox.index') }}" class="btn btn-secondary shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Mailbox
                </a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Mailbox Sidebar -->
                <div class="col-md-3">
                    <a href="{{ route('mailbox.index') }}" class="btn btn-outline-primary btn-block mb-3 shadow-sm" style="border-radius: 8px; font-weight: 600; padding: 10px;">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Inbox
                    </a>

                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-light">
                            <h3 class="card-title font-weight-bold" style="font-size: 15px;"><i class="fas fa-folder mr-1 text-muted"></i> Mailbox</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'inbox']) }}" class="nav-link">
                                        <i class="fas fa-inbox mr-2"></i> Inbox
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="nav-link">
                                        <i class="far fa-paper-plane mr-2"></i> Sent
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'draft']) }}" class="nav-link">
                                        <i class="far fa-file-alt mr-2"></i> Drafts
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Compose Form -->
                <div class="col-md-9">
                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-white py-3">
                            <h3 class="card-title font-weight-bold" style="font-size: 17px; color: #1e293b;">
                                <i class="fas fa-envelope-open-text text-primary mr-1"></i> Send Email to Client
                            </h3>
                        </div>

                        <form action="{{ route('mailbox.send') }}" method="POST" enctype="multipart/form-data" id="composeForm">
                            @csrf
                            <div class="card-body">
                                <!-- Company Selector -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Select Client / Company:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" name="company_id" id="companySelect">
                                            <option value="">-- Choose Client Company (Auto-fills email) --</option>
                                            @foreach($companies as $comp)
                                                <option value="{{ $comp->id }}"
                                                        data-email="{{ $comp->email_primary ?: $comp->email_alternative }}"
                                                        data-name="{{ $comp->name }}">
                                                    {{ $comp->name }} ({{ $comp->email_primary ?: ($comp->email_alternative ?: 'No Email') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- To Email -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">To Email <span class="text-danger">*</span>:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="to_email" id="toEmail" placeholder="client1@company.com, client2@company.com" value="{{ old('to_email', $toEmail ?? '') }}" required>
                                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> You can enter multiple recipient emails separated by commas or semicolons.</small>
                                    </div>
                                </div>

                                <!-- CC Email -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">CC Email:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="cc_email" id="ccEmail" placeholder="cc1@company.com, cc2@company.com" value="{{ old('cc_email') }}">
                                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Send carbon copy (CC) to additional team members or managers.</small>
                                    </div>
                                </div>

                                <!-- To Name -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Recipient Name:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="to_name" id="toName" placeholder="Client Name or Company" value="{{ old('to_name') }}">
                                    </div>
                                </div>

                                <!-- Attach Certificate (Multiple) -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Attach Certificates:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control select2" name="certificate_ids[]" id="certificateSelect" multiple data-placeholder="Select one or multiple certificates to attach...">
                                            @foreach($certificates as $cert)
                                                <option value="{{ $cert->id }}"
                                                        data-company-id="{{ $cert->company_id }}"
                                                        data-is-today="{{ $cert->created_at && $cert->created_at->isToday() ? '1' : '0' }}"
                                                        data-cert-num="{{ $cert->certificate_number }}"
                                                        data-customer="{{ $cert->customer_name }}"
                                                        data-desc="{{ $cert->equipment_description }}"
                                                        data-date="{{ $cert->certificate_date ? $cert->certificate_date->format('d-M-Y') : '' }}"
                                                        data-valid="{{ $cert->next_calibration_date ? $cert->next_calibration_date->format('d-M-Y') : '' }}"
                                                        {{ (isset($certId) && (is_array($certId) ? in_array($cert->id, $certId) : $certId == $cert->id)) ? 'selected' : '' }}>
                                                    {{ $cert->certificate_number }} - {{ $cert->equipment_description }} ({{ $cert->customer_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-2 d-flex justify-content-between align-items-center">
                                            <small class="text-muted" id="certNoticeText"><i class="fas fa-info-circle mr-1"></i> Showing only today's generated certificates for the selected client company.</small>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-primary mr-1" id="selectAllCertsBtn">
                                                    <i class="fas fa-check-double mr-1"></i> Select All Certificates
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllCertsBtn">
                                                    <i class="fas fa-times mr-1"></i> Clear Selection
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Label Tag -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Folder Label:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control" name="label" id="labelSelect">
                                            <option value="Certificate" selected>Certificate</option>
                                            <option value="Client">Client</option>
                                            <option value="Work">Work</option>
                                            <option value="Important">Important</option>
                                            <option value="Personal">Personal</option>
                                            <option value="Order Created">Order Created</option>
                                            <option value="Certificate Done Without Payment">Certificate Done Without Payment</option>
                                            <option value="Certificate and Payment All Done">Certificate and Payment All Done</option>
                                        </select>
                                        <div class="alert alert-warning py-2 px-3 mt-2 shadow-sm" id="noPaymentNotice" style="display: none; border-left: 4px solid #f59e0b; border-radius: 6px; font-size: 13.5px; background: #fffbe6; color: #b45309;">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            <strong>Note:</strong> When <strong>Certificate Done Without Payment</strong> is selected, attaching certificates will send <strong>ONLY the Certificate QR Code verification slip</strong> instead of the full certificate PDF document.
                                        </div>
                                    </div>
                                </div>

                                <!-- Subject -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Subject <span class="text-danger">*</span>:</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="subject" id="emailSubject" placeholder="Enter email subject" value="{{ old('subject', $subject ?? 'Calibration Certificate Ready') }}" required>
                                    </div>
                                </div>

                                <!-- Body -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Message <span class="text-danger">*</span>:</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control" name="body" id="emailBody" rows="8" placeholder="Type your message here..." required>{{ old('body', "Dear Client,\n\nWe are pleased to inform you that your calibration work has been successfully completed. Your official Calibration Certificate is ready for review and download.\n\nPlease find the details and download options attached.\n\nBest regards,\nPeerless Calibration Services Ltd.") }}</textarea>
                                    </div>
                                </div>

                                <!-- Attachments (Company PDF List) -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Attachments:</label>
                                    <div class="col-sm-10">
                                        <select class="form-control select2" name="attachment_cert_ids[]" id="attachmentCertSelect" multiple data-placeholder="Select company generated PDF(s) to attach...">
                                            @foreach($allCertificates as $cert)
                                                <option value="{{ $cert->id }}"
                                                        data-company-id="{{ $cert->company_id }}"
                                                        data-customer="{{ $cert->customer_name }}"
                                                        data-cert-num="{{ $cert->certificate_number }}"
                                                        data-desc="{{ $cert->equipment_description }}">
                                                    {{ $cert->certificate_number }} - {{ $cert->equipment_description }} ({{ $cert->customer_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted"><i class="fas fa-file-pdf mr-1 text-danger"></i> Showing all generated PDF certificates for the selected client company.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer bg-white text-right py-3 border-top">
                                <button type="button" class="btn btn-secondary mr-2" id="saveDraftBtn">
                                    <i class="far fa-save mr-1"></i> Save as Draft
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm" style="font-weight: 600; padding: 10px 24px;">
                                    <i class="fas fa-paper-plane mr-1"></i> Send Email
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        var allCertOptions = [];
        var allAttachmentCertOptions = [];

        $(document).ready(function() {
            // Save all original certificate options on page load
            $('#certificateSelect option').each(function() {
                if ($(this).val()) {
                    allCertOptions.push({
                        val: $(this).val(),
                        text: $(this).text(),
                        companyId: $(this).data('company-id'),
                        customer: $(this).data('customer'),
                        isToday: $(this).data('is-today'),
                        certNum: $(this).data('cert-num'),
                        desc: $(this).data('desc'),
                        date: $(this).data('date'),
                        valid: $(this).data('valid'),
                        selected: $(this).is(':selected')
                    });
                }
            });

            // Save all original attachment certificate options
            $('#attachmentCertSelect option').each(function() {
                if ($(this).val()) {
                    allAttachmentCertOptions.push({
                        val: $(this).val(),
                        text: $(this).text(),
                        companyId: $(this).data('company-id'),
                        customer: $(this).data('customer'),
                        certNum: $(this).data('cert-num'),
                        desc: $(this).data('desc')
                    });
                }
            });

            filterCertificatesByCompany();
            filterAttachmentCertsByCompany();
        });

        // Filter Certificates dynamically based on selected Company (Strictly only today's generated certificates)
        function filterCertificatesByCompany() {
            let selectedComp = $('#companySelect').find(':selected');
            let companyId = $('#companySelect').val();
            let companyName = selectedComp.data('name');

            var $select = $('#certificateSelect');
            $select.empty();

            var currentSelectedVals = [];
            var matchCount = 0;

            allCertOptions.forEach(function(item) {
                let match = false;
                // Only allow certificates generated TODAY
                if (item.isToday == '1' || item.isToday == 1) {
                    if (companyId && item.companyId == companyId) {
                        match = true;
                    } else if (companyId && companyName && item.customer && item.customer.toLowerCase().includes(companyName.toLowerCase())) {
                        match = true;
                    } else if (!companyId) {
                        match = true;
                    }
                }

                if (match) {
                    matchCount++;
                    let newOption = new Option(item.text, item.val, false, false);
                    $(newOption).attr({
                        'data-company-id': item.companyId,
                        'data-customer': item.customer,
                        'data-is-today': item.isToday,
                        'data-cert-num': item.certNum,
                        'data-desc': item.desc,
                        'data-date': item.date,
                        'data-valid': item.valid
                    });
                    $select.append(newOption);
                    if (item.selected) {
                        currentSelectedVals.push(item.val);
                    }
                }
            });

            if (currentSelectedVals.length > 0) {
                $select.val(currentSelectedVals);
            }

            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            let placeholderText = matchCount > 0 
                ? 'Select one or multiple certificates to attach...' 
                : 'No certificates generated today for this client company';

            $select.select2({
                placeholder: placeholderText
            });

            // Update info notice text below select
            let $notice = $('#certNoticeText');
            if ($notice.length) {
                if (companyId && matchCount === 0) {
                    $notice.html('<i class="fas fa-exclamation-circle text-warning mr-1"></i> No certificates were generated today for the selected client company.');
                } else if (matchCount === 0) {
                    $notice.html('<i class="fas fa-exclamation-circle text-warning mr-1"></i> No certificates were generated today.');
                } else {
                    $notice.html('<i class="fas fa-info-circle mr-1"></i> Showing only today\'s generated certificates for the selected client company (' + matchCount + ' available).');
                }
            }

            $select.trigger('change');
        }

        // Filter Attachments dropdown dynamically based on selected Company
        function filterAttachmentCertsByCompany() {
            let selectedComp = $('#companySelect').find(':selected');
            let companyId = $('#companySelect').val();
            let companyName = selectedComp.data('name');

            var $select = $('#attachmentCertSelect');
            if (!$select.length) return;
            $select.empty();

            allAttachmentCertOptions.forEach(function(item) {
                let match = false;
                if (companyId && item.companyId == companyId) {
                    match = true;
                } else if (companyId && companyName && item.customer && item.customer.toLowerCase().includes(companyName.toLowerCase())) {
                    match = true;
                } else if (!companyId) {
                    match = true;
                }

                if (match) {
                    let newOption = new Option(item.text, item.val, false, false);
                    $(newOption).attr({
                        'data-company-id': item.companyId,
                        'data-customer': item.customer,
                        'data-cert-num': item.certNum,
                        'data-desc': item.desc
                    });
                    $select.append(newOption);
                }
            });

            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }

            $select.select2({
                placeholder: 'Select company generated PDF(s) to attach...'
            });
        }

        // Select All Certificates Button Click
        $('#selectAllCertsBtn').on('click', function() {
            let selectedVals = [];
            $('#certificateSelect option').each(function() {
                if ($(this).val()) {
                    selectedVals.push($(this).val());
                }
            });
            $('#certificateSelect').val(selectedVals).trigger('change');
        });

        // Clear Selection Button Click
        $('#deselectAllCertsBtn').on('click', function() {
            $('#certificateSelect').val([]).trigger('change');
        });

        // Company dropdown change
        $('#companySelect').on('change', function() {
            let selected = $(this).find(':selected');
            let email = selected.data('email');
            let name = selected.data('name');
            if (email) {
                $('#toEmail').val(email);
            }
            if (name) {
                $('#toName').val(name);
            }
            filterCertificatesByCompany();
            filterAttachmentCertsByCompany();
        });

        // Certificate dropdown change (Multiple support)
        $('#certificateSelect').on('change', function() {
            let selectedOptions = $(this).find(':selected');
            let certNums = [];
            let descriptions = [];
            let customerName = '';

            selectedOptions.each(function() {
                let certNum = $(this).data('cert-num');
                let desc = $(this).data('desc');
                let cust = $(this).data('customer');

                if (certNum) certNums.push(certNum);
                if (desc) descriptions.push(desc);
                if (cust && !customerName) customerName = cust;
            });

            if (certNums.length > 0) {
                $('#emailSubject').val(`Calibration Certificates Ready - ${certNums.join(', ')}`);
                if (customerName && !$('#toName').val()) {
                    $('#toName').val(customerName);
                }
                let certListText = certNums.map((num, idx) => `${idx + 1}. ${num} (${descriptions[idx] || 'Equipment'})`).join('\n');
                let bodyTemplate = `Dear ${customerName || 'Valued Client'},\n\nWe are pleased to inform you that your calibration work has been successfully completed.\n\nAttached Certificate(s):\n${certListText}\n\nYour certificate PDF document(s) are attached to this email.\n\nBest regards,\nPeerless Calibration Services Ltd.`;
                $('#emailBody').val(bodyTemplate);
            }
        });

        // Toggle No Payment notice on label change
        function toggleNoPaymentNotice() {
            if ($('#labelSelect').val() === 'Certificate Done Without Payment') {
                $('#noPaymentNotice').slideDown(200);
            } else {
                $('#noPaymentNotice').slideUp(200);
            }
        }

        $('#labelSelect').on('change', toggleNoPaymentNotice);

        // Run filtering on page load
        $(document).ready(function() {
            filterCertificatesByCompany();
            toggleNoPaymentNotice();
        });

        // Save Draft AJAX
        $('#saveDraftBtn').on('click', function() {
            let formData = $('#composeForm').serialize();
            $.ajax({
                url: '{{ route("mailbox.save-draft") }}',
                method: 'POST',
                data: formData,
                success: function(res) {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Draft Saved',
                            text: 'Your email has been saved to Drafts.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                }
            });
        });
    </script>
@endsection
