<!DOCTYPE html>

<html lang="en">
<head>
    <title>Add Appointment</title>
    @include('header')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: auto;
            padding-top: 20px;
        }
        .form-group {
            display: flex;
            width: 100%;
        }
        .form-control {
            flex-grow: 1;
        }
        .spinner-border {
            display: none;
            margin-left: 10px;
        }
        .tile-icon {
            height: 30px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body class="bg-gray-100">
@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row mt-2 d-flex justify-content-center align-items-center" style="min-height: 80vh;" style="background-color: #ecf1f5; border-radius: 40px; max-width:100%; height:auto;">
        <div class="text-center mt-2">
            <h1>Add Appointment Using Barcode</h1>
        </div>
    {{-- Logo Image Smaller --}}
        <div class="text-center mt-4">
            <img src="{{ asset('assets/img/logos/logo.png') }}" alt="Medlink" style="height:100px;">
        </div>
        {{-- Barcode Form First --}}
        <div class="row form-container">
            <div class="col-md-8">
                <form action="{{ route('appoimentAdd.barcode') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Type your Barcode Number" style="background:transparent;">
                        <button type="button" id="subbtn" class="btn btn-primary ml-2">
                            Submit
                            <div class="spinner-border spinner-border-sm text-light" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    {{-- Tiles Section After Form --}}
    <div class="row text-center mt-4">
<div class="col-md-4 mb-3">
    <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="black" class="mr-2" viewBox="0 0 16 16">
                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0-0.001-6.001A3 3 0 0 0 8 8z"/>
            </svg>
        <h6>Patients</h6>
        <h3><b>{{ $totalPatients ?? 0 }}</b></h3>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-person-plus mb-2" viewBox="0 0 16 16">
            <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
            <path fill-rule="evenodd" d="M8.5 13c0-1-2-3-4.5-3S-.5 12 0 13h8.5zM11 6a.5.5 0 0 1 .5.5V8h1.5a.5.5 0 0 1 0 1H11.5v1.5a.5.5 0 0 1-1 0V9H9a.5.5 0 0 1 0-1h1.5V6.5A.5.5 0 0 1 11 6z"/>
        </svg>
        <h6>Today’s Registrations</h6>
        <h3><b>{{ $todayUsers ?? 0 }}</b></h3>
    </div>
</div>

<div class="col-md-4 mb-3">
    <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="black" class="mr-2" viewBox="0 0 16 16">
                <path d="M3.5 0a.5.5 0 0 0 0 1H4v1h8V1h.5a.5.5 0 0 0 0-1h-9zM4 14a2 2 0 0 1-2-2V4h12v8a2 2 0 0 1-2 2H4z"/>
            </svg>
        <h6>Today’s Appointments</h6>
        <h3><b>{{ $todayAppointments ?? 0 }}</b></h3>
    </div>
</div>

</div>

</div>
</div>
 
<script>
    $(document).ready(function () {
        let isSubmitted = false;
   const $barcode = $("#barcode");
        const $subbtn = $("#subbtn");
         // 1. Hide button if input is initially empty
        if ($barcode.val().trim() === "") {
            $subbtn.hide();
        }
        // 2. Show/hide submit button dynamically
        $barcode.on("input", function () {
            const hasValue = $(this).val().trim() !== "";
            $subbtn.toggle(hasValue);
        });

        // Prevent form submit via Enter key multiple times
        $("#barcode").on("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                if (!isSubmitted) {
                    $("#subbtn").click();
                }
            }
        });

        $("#subbtn").on("click", function (event) {
            if (isSubmitted) {
                event.preventDefault();
                return;
            }

            isSubmitted = true;
            var button = $(this);
            button.prop("disabled", true);
            button.find('.spinner-border').show();
                // Optional: clear the input after submission
            $subbtn.hide();
            $(this).closest('form').submit();
            $barcode.val('');

            // Optional: re-enable after a few seconds if needed
            setTimeout(() => {
                isSubmitted = false;
                button.prop("disabled", false);
                button.find('.spinner-border').hide();
            }, 2000); // 2 seconds block
        });
    });
</script>

@endsection
@include('footer')
</body>
</html>
