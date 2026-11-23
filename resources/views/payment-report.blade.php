@extends('layouts.app')
@section('css')
    <style>
        @media print {
            .pagebreak {
                page-break-before: always;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12" align="center">
                <img class="img-responsive" src="{{asset('public/logo.png')}}" width="120px" alt="Logo">
                <h2 class="mt-2">Postgraduate Admission 2024-2025</h2>
                <h2>Dhaka University of Engineering & Technology, Gazipur</h2>
                <h4>Gazipur - 1707</h4>
            </div>
        </div>
        <hr>

        <div class="row">
            <div class="col-md-12" align="center">
                <h3>Application Summary</h3><br>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-auto">
                <table class="table table-responsive">
                    <thead>
                    <tr>
                        <th>Department</th>
                        <th>Admission</th>
                        <th>Equivalance</th>
                    </tr>
                    @php($total = 0)
                    @foreach($departments as $department)
                        <tr>
                            <td>{{$department->short_name}}</td>
                            <td>{{$admission_fees->where('department_id',$department->id)->count()}}</td>
                            <td>{{$equivalance_fees->where('department_id',$department->id)->count()}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <th>Total Application</th>
                        <th>{{$admission_fees->count()}}</th>
                        <th>{{$equivalance_fees->count()}}</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>


        <div class="pagebreak"></div>
        <div class="row mt-5">
            <div class="col-md-12" align="center">
                <h3>Payment Summary by Payment Gateway</h3><br>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Application Type</th>
                        <th>Method (Bank)</th>
                        <th>Number of Application</th>
                        <th>Payment</th>
                    </tr>
                    </thead>
                    <tbody>
                    {{-- Admission methods --}}
                    @foreach($admission_method_summaries as $row)
                        <tr>
                            <td>Admission</td>
                            <td>{{ $row->bankname }}</td>
                            <td>{{ $row->applications }}</td>
                            <td>{{ $row->total_amount }}</td>
                        </tr>
                    @endforeach

                    {{-- Equivalance methods --}}
                    @foreach($equivalance_method_summaries as $row)
                        <tr>
                            <td>Equivalance</td>
                            <td>{{ $row->bankname }}</td>
                            <td>{{ $row->applications }}</td>
                            <td>{{ $row->total_amount }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>



        <div class="row mt-5">
            <div class="col-md-12" align="center">
                <h3>Payment Summary</h3>
                <div class="text-muted" style="font-size: 0.95rem;">
                    <strong>&bull;</strong> Eligibility Test Fee = {{ (int)($equivalanceType->fee ?? 0) == ($equivalanceType->fee ?? 0) ? (int)($equivalanceType->fee ?? 0) : ($equivalanceType->fee ?? 0) }}<br>
                    <strong>&bull;</strong> Admission Test Fee = {{ (int)($admissionType->fee ?? 0) == ($admissionType->fee ?? 0) ? (int)($admissionType->fee ?? 0) : ($admissionType->fee ?? 0) }}
                </div>
                <br>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <table class="table table-striped">
                    <thead>
                    <th>Application Type</th>
                    <th>Method</th>
                    <th>Number of Application</th>
                    <th>Payment</th>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Admission</td>
                        <td>Bkash/Agrani</td>
                        <td>
                            {{ $admission_fees->count() }}
                            <div class="small text-muted">
                                <strong>&bull;</strong> Paid Applicant={{ $admission_paid_count }}<br>
                                <strong>&bull;</strong> University member={{ $admission_uni_member_count }}
                            </div>
                        </td>
                        <td>{{ $admission_total_amount }}</td>
                    </tr>
                    <tr>
                        <td>Equivalance</td>
                        <td>Bkash/Agrani</td>
                        <td>
                            {{ $equivalance_fees->count() }}
                            <div class="small text-muted">
                                <strong>&bull;</strong> Paid applicant={{ $equivalance_paid_count }}
                            </div>
                        </td>
                        <td>{{ $equivalance_total_amount }}</td>
                    </tr>
                    </tbody>
                </table>

            </div>
        </div>
        <div class="row">
            <div class="col-md-12" align="center">
                <p>This is a system generated report from PostGraduate Admission System.
                    <br>Date & Time: {{date("Y/m/d h:i:sa")}}
                    <br>Powered By: ICT Cell, DUET</p>
            </div>
        </div>





        <div class="pagebreak"></div>
        <div id="content">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <p>Payment information of admission applications:</p>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>SL</th>
                            <th>Department/Institute</th>
                            <th>Application Roll</th>
                            <th>Name</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($i = 1)
                        @foreach($admission_fees as $admission_fee)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$admission_fee->department->short_name}}</td>
                                <td>{{$admission_fee->roll}}</td>
                                <td>{{$admission_fee->user->name}}</td>
                                <td>{{ $admission_fee->payment?->payment_type === 'university_member' ? '' : ($admission_fee->payment?->trxid ?? 'no-payment') }}</td>
                                <td>{{ $admission_fee->payment?->paymentdate ?? '-' }}</td>
                                <td>{{ $admission_fee->payment?->bankname ?? '-' }}</td>
                                <td>{{ $admission_fee->payment?->amount ?? '-' }}</td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <div class="pagebreak"></div>
        <div id="content">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <p>Payment information of equivalance applications:</p>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>SL</th>
                            <th>Department/Institute</th>
                            <th>Application Roll</th>
                            <th>Name</th>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php($i = 1)


                        @foreach($equivalance_fees as $equivalance_fee)
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$equivalance_fee->department->short_name}}</td>
                                <td>{{$equivalance_fee->roll}}</td>
                                <td>{{$equivalance_fee->user->name}}</td>
                                <td>{{$equivalance_fee->payment->trxid}}</td>
                                <td>{{$equivalance_fee->payment->paymentdate}}</td>
                                <td>{{$equivalance_fee->payment->bankname}}</td>
                                <td>{{$equivalance_fee->payment->amount}}</td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
@endsection
@section('script')

@endsection
