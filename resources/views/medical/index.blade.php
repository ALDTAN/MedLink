<!DOCTYPE html>
<html lang="en">
<head>
    <title>Generate Medical Report</title>
  @include('header')
    <style>
        body {
            font-size: 16px;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .preview-box {
            border: 2px solid #000;
            padding: 20px;
            margin-top: 30px;
        }

        .clinic-header {
            font-size: 16px;
            text-align: center;
            line-height: 1.6;
            font-weight: bold;
        }

        label {
            font-weight: 600;
        }

        .form-group input {
            font-size: 15px;
        }

        .form-row {
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="g-sidenav-show  bg-gray-100">@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <div class="text-center">
    <h3 class="mb-4">📝 Search Patient to Generate Medical Report</h3>
        <div class="text-center my-6">
            <img src="{{ asset('assets/img/logos/logo.png') }}" alt="Medlink" style="height:200px;">
        </div>
    <form action="{{ route('report.index') }}" method="GET" class="form-inline justify-content-center mb-2">
        <input type="text" name="name" class="form-control mr-2" placeholder="Enter Patient Name" value="{{ request('name') }}">
        <button type="submit" class="btn btn-primary mt-2">Search</button>
    </form>
</div>


    {{-- Patient not found --}}
    @if($notFound)
        <div class="alert alert-danger">Patient not found.</div>
    @endif

    {{-- Patient found --}}
    @if($patient)
        <form action="{{ route('report.print') }}" method="POST" target="_blank">
            @csrf
            <input type="hidden" name="patient_id" value="{{ $patient->id }}">
            <input type="hidden" name="name" value="{{ $patient->name }}">
            <input type="hidden" name="address" value="{{ $patient->address }}">

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Treatment Given</label>
                    <input type="text" name="treatment" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Date of Treatment (Start)</label>
                    <input type="date" name="date1" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Date of Treatment (End)</label>
                    <input type="date" name="date2" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-2">
                    <label>Charged Amount (Rs.)</label>
                    <input type="text" name="amount" class="form-control" required>
                </div>
                     <div class="form-group text-right col-md-6">
                     <button type="submit" class="btn btn-success mt-4">🖨️ Print Report</button>
                </div>      

            </div>

            {{-- Live Preview Box --}}
            <div class="preview-box">
                <div class="clinic-header mb-2">
                    SUWA SEWANA MEDICAL CENTER<br>
                    NO:78, Badulla Road, Lellopitiya, Rathnapura<br>
                    T.P.045 22 75 111 | Hotline: 070 62 22 300<br>
                    Mail: suwasewanatreat@gmail.com
                </div>

                <p class="mt-2">
                    This is to certify that Mr/Mrs/Miss <b>{{ $patient->name }}</b> of <b>{{ $patient->address }}</b>
                    was under my medical treatment for <b><span id="treatment-preview">[Treatment]</span></b>
                    from <b><span id="date1-preview">[Date1]</span></b> to <b><span id="date2-preview">[Date2]</span></b>
                    and was charged <b>Rs. <span id="amount-preview">[Amount]</span></b> for treatment, investigation, and consultation.
                </p>

                <div class="mt-5 text-right pr-4">
                    <p>Thank You,</p>
                    <br><br>
                    <p>..........................</p>
                    <p>Doctor in Charge</p>
                </div>
            </div>

        </form>
    @endif
</div>

{{-- Live Update Script --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const treatment = document.querySelector('input[name="treatment"]');
        const date1 = document.querySelector('input[name="date1"]');
        const date2 = document.querySelector('input[name="date2"]');
        const amount = document.querySelector('input[name="amount"]');

        const updatePreview = () => {
            document.getElementById('treatment-preview').textContent = treatment.value || '[Treatment]';
            document.getElementById('date1-preview').textContent = date1.value || '[Date1]';
            document.getElementById('date2-preview').textContent = date2.value || '[Date2]';
            document.getElementById('amount-preview').textContent = amount.value || '[Amount]';
        };

        [treatment, date1, date2, amount].forEach(input => {
            input.addEventListener('input', updatePreview);
        });
    });
</script>
@endsection
</body>
</html>
