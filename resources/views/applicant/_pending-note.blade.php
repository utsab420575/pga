{{-- Message under the "Pending for approval" badge. Expects $application. --}}
@if((int) $application->final_submit === 1)
    <small class="d-block text-success mt-1">
        Your application has been submitted successfully and is now pending for approval.
    </small>
@else
    <small class="d-block text-danger mt-1">
        Your application is not submitted yet. Please complete it and press Final Submit.
    </small>
@endif
