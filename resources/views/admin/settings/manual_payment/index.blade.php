@extends('layouts.app')

@section('css')
<style>
    .table thead th { white-space: nowrap; }
    .badge-university { background-color: #0d6efd; color: #fff; }
    .badge-applicant  { background-color: #6c757d; color: #fff; }

    /* Live search boxes */
    .search-wrap { position: relative; }
    .search-wrap .fa-search {
        position: absolute; left: 10px; top: 50%;
        transform: translateY(-50%); color: #adb5bd; pointer-events: none; z-index:5;
    }
    .search-wrap input { padding-left: 32px; }

    tr.hidden-row { display: none; }

    /* File input: show filename */
    .file-pick-wrap { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
    .file-pick-wrap label.pick-btn {
        cursor:pointer; margin:0;
        background:#f8f9fa; border:1px solid #ced4da;
        border-radius:4px; padding:3px 10px;
        font-size:.85rem; white-space:nowrap;
        display:inline-flex; align-items:center; gap:4px;
    }
    .file-pick-wrap label.pick-btn:hover { background:#e2e6ea; }
    .file-pick-wrap input[type=file] { display:none; }
    .file-name-display {
        font-size:.82rem; color:#495057;
        max-width:200px; overflow:hidden;
        text-overflow:ellipsis; white-space:nowrap;
        border:1px dashed #ced4da; border-radius:4px;
        padding:3px 8px; background:#fff;
        min-width:120px;
    }
    .file-name-display.has-file { color:#155724; border-color:#28a745; background:#d4edda; }
</style>
@endsection

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="row mb-3">
        <div class="col text-center">
            <h3><i class="fas fa-university mr-2 text-info"></i>Faculty Payment</h3>
            <small class="text-muted">
                Manually record payment (amount=0) for university faculty members applying for Admission (Type 1).
            </small>
        </div>
    </div>

    @include('admin.settings._flash')

    @php
        $unpaid = $applicants->filter(fn($a) => !(int)($a->payment_status ?? 0));
        $paid   = $applicants->filter(fn($a) =>  (int)($a->payment_status ?? 0));
    @endphp

    {{-- ── Bootstrap 4 Tabs ───────────────────────────────────────── --}}
    <ul class="nav nav-tabs" id="fpTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab-unpaid" data-toggle="tab" href="#pane-unpaid" role="tab">
                <i class="fas fa-clock mr-1 text-warning"></i>
                Unpaid
                <span class="badge badge-warning ml-1">{{ $unpaid->count() }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-paid" data-toggle="tab" href="#pane-paid" role="tab">
                <i class="fas fa-check-circle mr-1 text-success"></i>
                Paid
                <span class="badge badge-success ml-1">{{ $paid->count() }}</span>
            </a>
        </li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-3 bg-white" id="fpTabContent">

        {{-- ══════════════════════════════════════════════════════════
             TAB 1 — UNPAID
        ══════════════════════════════════════════════════════════ --}}
        <div class="tab-pane fade show active" id="pane-unpaid" role="tabpanel">

            {{-- Search --}}
            <div class="search-wrap mb-3" style="max-width:420px;">
                <i class="fas fa-search"></i>
                <input type="text" id="unpaid-search" class="form-control form-control-sm"
                       placeholder="Search Roll, Name, Phone, Department…" autocomplete="off">
            </div>

            @if($unpaid->isEmpty())
                <div class="alert alert-success">No unpaid admission applicants.</div>
            @else
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="unpaid-table">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>Dept</th>
                            <th>Roll</th>
                            <th>Name / Phone</th>
                            <th>Permission Doc <span class="text-danger">*</span></th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @php $i = 1; @endphp
                    @foreach($unpaid as $applicant)
                        @php
                            $dept  = optional($applicant->department)->short_name ?? '';
                            $name  = optional($applicant->user)->name ?? '';
                            $phone = optional($applicant->user)->phone ?? '';
                            $roll  = $applicant->roll ?? '';
                        @endphp
                        <tr data-search="{{ strtolower($dept.' '.$roll.' '.$name.' '.$phone) }}">
                            <td>{{ $i++ }}</td>
                            <td>{{ $dept ?: '-' }}</td>
                            <td>{{ $roll }}</td>
                            <td>{{ $name }}<br><small class="text-muted">{{ $phone }}</small></td>

                            {{-- File picker + filename display --}}
                            <td>
                                <form
                                    id="form-submit-{{ $applicant->id }}"
                                    action="{{ route('admin.manual_payment.store', $applicant->id) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                >
                                    @csrf
                                    <div class="file-pick-wrap">
                                        {{-- hidden file input --}}
                                        <input
                                            type="file"
                                            id="file-{{ $applicant->id }}"
                                            name="document"
                                            accept=".pdf,.jpg,.jpeg,.png"
                                        >
                                        {{-- styled label acts as button --}}
                                        <label for="file-{{ $applicant->id }}" class="pick-btn">
                                            <i class="fas fa-paperclip"></i> Choose File
                                        </label>
                                        {{-- filename display --}}
                                        <span class="file-name-display" id="fname-{{ $applicant->id }}">
                                            No file chosen
                                        </span>
                                    </div>
                            </td>

                            <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-success btn-manual-submit"
                                        data-form="form-submit-{{ $applicant->id }}"
                                        data-file="file-{{ $applicant->id }}"
                                        data-roll="{{ $roll }}"
                                    >
                                        <i class="fas fa-check-circle mr-1"></i>Manual Payment
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="unpaid-no-match" style="display:none;">
                        <td colspan="6" class="text-center text-muted py-3">
                            <i class="fas fa-search mr-1"></i>No matching applicants found.
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            @endif
        </div>{{-- /pane-unpaid --}}

        {{-- ══════════════════════════════════════════════════════════
             TAB 2 — PAID
        ══════════════════════════════════════════════════════════ --}}
        <div class="tab-pane fade" id="pane-paid" role="tabpanel">

            {{-- Search --}}
            <div class="search-wrap mb-3" style="max-width:420px;">
                <i class="fas fa-search"></i>
                <input type="text" id="paid-search" class="form-control form-control-sm"
                       placeholder="Search Roll, Name, Phone, Dept, Type…" autocomplete="off">
            </div>

            @if($paid->isEmpty())
                <div class="alert alert-warning">No paid admission applicants yet.</div>
            @else
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="paid-table">
                    <thead class="thead-light">
                        <tr>
                            <th>SL</th>
                            <th>Dept</th>
                            <th>Roll</th>
                            <th>Name / Phone</th>
                            <th>TrxID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Doc</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @php $j = 1; @endphp
                    @foreach($paid as $applicant)
                        @php
                            $pmt   = $applicant->payment;
                            $dept  = optional($applicant->department)->short_name ?? '';
                            $name  = optional($applicant->user)->name ?? '';
                            $phone = optional($applicant->user)->phone ?? '';
                            $roll  = $applicant->roll ?? '';
                            $type  = optional($pmt)->payment_type === 'university_member' ? 'university member' : 'applicant online';
                            $trxid = optional($pmt)->trxid ?? '';
                        @endphp
                        <tr data-search="{{ strtolower($dept.' '.$roll.' '.$name.' '.$phone.' '.$type.' '.$trxid) }}">
                            <td>{{ $j++ }}</td>
                            <td>{{ $dept ?: '-' }}</td>
                            <td>{{ $roll }}</td>
                            <td>{{ $name }}<br><small class="text-muted">{{ $phone }}</small></td>
                            <td><small>{{ $trxid ?: '-' }}</small></td>
                            <td>
                                {{ optional($pmt)->paymentdate
                                    ? \Carbon\Carbon::parse($pmt->paymentdate)->format('d M Y')
                                    : '-' }}
                            </td>
                            <td>{{ optional($pmt)->amount !== null ? number_format($pmt->amount, 2) : '-' }}</td>
                            <td>
                                @if(optional($pmt)->payment_type === 'university_member')
                                    <span class="badge badge-university">University Member</span>
                                @else
                                    <span class="badge badge-applicant">Applicant</span>
                                @endif
                            </td>
                            <td>
                                @if(optional($pmt)->payment_type === 'university_member' && optional($pmt)->document)
                                    <a href="{{ route('admin.manual_payment.document', $applicant->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Download Permission Document">
                                        <i class="fas fa-file-download"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if(optional($pmt)->payment_type === 'university_member')
                                    <form
                                        id="form-undo-{{ $applicant->id }}"
                                        action="{{ route('admin.manual_payment.undo', $applicant->id) }}"
                                        method="POST" class="d-inline"
                                    >
                                        @csrf
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger btn-manual-undo"
                                            data-form="form-undo-{{ $applicant->id }}"
                                            data-roll="{{ $roll }}"
                                        >
                                            <i class="fas fa-undo mr-1"></i>Undo
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">Online</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr id="paid-no-match" style="display:none;">
                        <td colspan="10" class="text-center text-muted py-3">
                            <i class="fas fa-search mr-1"></i>No matching applicants found.
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            @endif
        </div>{{-- /pane-paid --}}

    </div>{{-- /tab-content --}}
</div>
@endsection

@section('script')
<script>
// ═══════════════════════════════════════════════
//  FILE INPUT — show chosen filename live
// ═══════════════════════════════════════════════
document.querySelectorAll('input[type="file"]').forEach(function(input) {
    input.addEventListener('change', function() {
        var display = document.getElementById('fname-' + this.id.replace('file-', ''));
        if (!display) return;
        if (this.files && this.files.length) {
            display.textContent = this.files[0].name;
            display.classList.add('has-file');
        } else {
            display.textContent = 'No file chosen';
            display.classList.remove('has-file');
        }
    });
});

// ═══════════════════════════════════════════════
//  LIVE FILTER
// ═══════════════════════════════════════════════
function setupLiveFilter(tableId, inputId, noMatchId) {
    var input   = document.getElementById(inputId);
    var noMatch = document.getElementById(noMatchId);
    if (!input) return;

    input.addEventListener('input', function() {
        var q    = this.value.trim().toLowerCase();
        var rows = document.querySelectorAll('#' + tableId + ' tbody tr[data-search]');
        var vis  = 0;

        rows.forEach(function(row) {
            var match = !q || row.dataset.search.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) vis++;
        });

        if (noMatch) noMatch.style.display = vis === 0 ? '' : 'none';
    });
}

setupLiveFilter('unpaid-table', 'unpaid-search', 'unpaid-no-match');
setupLiveFilter('paid-table',   'paid-search',   'paid-no-match');


// ═══════════════════════════════════════════════
//  SUBMIT — validate file chosen, then confirm
// ═══════════════════════════════════════════════
document.addEventListener('click', async function(e) {
    var btn = e.target.closest('.btn-manual-submit');
    if (!btn) return;

    var formId  = btn.dataset.form;
    var fileId  = btn.dataset.file;
    var roll    = btn.dataset.roll;
    var form    = document.getElementById(formId);
    var fileEl  = document.getElementById(fileId);

    if (!fileEl || !fileEl.files.length) {
        Swal.fire({
            icon: 'warning',
            title: 'No document selected',
            text: 'Please choose a permission document before recording the payment.',
        });
        return;
    }

    var result = await Swal.fire({
        icon: 'question',
        title: 'Record Faculty Payment?',
        html: 'Record a <strong>manual payment (৳0)</strong> for Roll: <strong>' + roll + '</strong>?<br>'
            + '<small class="text-muted">This will mark the applicant as paid.</small>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Record it',
        confirmButtonColor: '#28a745',
        cancelButtonText: 'Cancel',
    });

    if (result.isConfirmed) {
        btn.disabled = true;
        form.submit();
    }
});


// ═══════════════════════════════════════════════
//  UNDO — confirm then submit
// ═══════════════════════════════════════════════
document.addEventListener('click', async function(e) {
    var btn = e.target.closest('.btn-manual-undo');
    if (!btn) return;

    var formId = btn.dataset.form;
    var roll   = btn.dataset.roll;

    var result = await Swal.fire({
        icon: 'warning',
        title: 'Undo Faculty Payment?',
        html: 'This will <strong>delete the payment record</strong> and permission document for Roll: <strong>' + roll + '</strong>.<br>'
            + '<small class="text-danger">The applicant\'s payment status will be reset to unpaid.</small>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Undo',
        confirmButtonColor: '#dc3545',
        cancelButtonText: 'Cancel',
    });

    if (result.isConfirmed) {
        btn.disabled = true;
        document.getElementById(formId).submit();
    }
});
</script>
@endsection
