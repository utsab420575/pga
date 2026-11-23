<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Department;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ManualPaymentController extends Controller
{
    // ---------------------------------------------------------------
    // LIST — all admission (type=1) applicants + manual-payment info
    // ---------------------------------------------------------------
    public function index()
    {
        // All type-1 applicants (paid OR unpaid) so admin can see the full picture
        $applicants = Applicant::with([
                'department:id,short_name',
                'user:id,name,phone',
                'payment',
            ])
            ->where('applicationtype_id', 1)
            ->orderBy('department_id')
            ->orderBy('roll')
            ->get();

        return view('admin.settings.manual_payment.index', compact('applicants'));
    }

    // ---------------------------------------------------------------
    // STORE — admin submits manual (amount=0) payment for one applicant
    // ---------------------------------------------------------------
    public function store(Request $request, int $applicantId)
    {
        $applicant = Applicant::with('payment')
            ->where('applicationtype_id', 1)
            ->findOrFail($applicantId);

        // Guard: already has a payment
        if ($applicant->payment) {
            return back()->withErrors('This applicant already has a payment record.');
        }

        $request->validate([
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ], [
            'document.required' => 'Permission document is required for university member payment.',
            'document.mimes'    => 'Only PDF, JPG, or PNG files are allowed.',
            'document.max'      => 'File size must not exceed 4 MB.',
        ]);

        // Build dated subfolder: storage/app/public/manual_payments/dd_mm_yyyy/
        $dateFolder = now()->format('d_m_Y');
        $dir        = "manual_payments/{$dateFolder}";

        // Store file in public disk: storage/app/public/manual_payments/dd_mm_yyyy/
        $file     = $request->file('document');
        $filename = 'MP-' . $applicantId . '-' . time() . '.' . $file->getClientOriginalExtension();
        $path     = $file->storeAs($dir, $filename, 'public'); // → storage/app/public/manual_payments/dd_mm_yyyy/

        // Unique TrxID: MANUAL-{applicant_id}-{YYYYMMDD}
        $trxid = 'MANUAL-' . $applicantId . '-' . now()->format('Ymd');

        DB::transaction(function () use ($applicant, $trxid, $path) {
            // 1. Insert payment row (path stored relative to public disk)
            Payment::create([
                'trxid'        => $trxid,
                'applicant_id' => $applicant->id,
                'amount'       => 0.00,
                'bankname'     => 'University Member',
                'method'       => 'manual',
                'paymentdate'  => now()->toDateString(),
                'payment_type' => 'university_member',
                'document'     => $path,  // e.g. manual_payments/23_11_2026/MP-5-1234567890.pdf
            ]);

            // 2. Mark applicant as paid
            $applicant->update(['payment_status' => 1]);
        });

        return back()->with('success', 'Manual payment recorded successfully for Roll: ' . $applicant->roll);
    }

    // ---------------------------------------------------------------
    // UNDO — delete manual payment, reset payment_status to 0
    // ---------------------------------------------------------------
    public function undo(int $applicantId)
    {
        $applicant = Applicant::with('payment')
            ->where('applicationtype_id', 1)
            ->findOrFail($applicantId);

        $payment = $applicant->payment;

        // Guard: only undo university_member payments, not real ones
        if (!$payment || $payment->payment_type !== 'university_member') {
            return back()->withErrors('No manual payment found for this applicant.');
        }

        DB::transaction(function () use ($applicant, $payment) {
            // 1. Delete the physical document from public disk
            if ($payment->document && Storage::disk('public')->exists($payment->document)) {
                Storage::disk('public')->delete($payment->document);
            }

            // 2. Delete the payment record
            $payment->delete();

            // 3. Reset payment_status
            $applicant->update(['payment_status' => 0]);
        });

        return back()->with('success', 'Manual payment undone for Roll: ' . $applicant->roll);
    }

    // ---------------------------------------------------------------
    // DOCUMENT VIEW — open/download the uploaded permission document
    // ---------------------------------------------------------------
    public function document(int $applicantId)
    {
        $applicant = Applicant::with('payment')
            ->where('applicationtype_id', 1)
            ->findOrFail($applicantId);

        $payment = $applicant->payment;

        if (!$payment || !$payment->document || !Storage::disk('public')->exists($payment->document)) {
            abort(404, 'Document not found.');
        }

        return Storage::disk('public')->download($payment->document);
    }
}
