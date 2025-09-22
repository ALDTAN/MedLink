<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Doctor Page</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @include('header')
</head>
    <style>
        @keyframes scrollRightToLeft {
            0% { left: 100%; }
            100% { left: -150%; }
        }
        .scrolling-text {
            white-space: nowrap;
            position: absolute;
            animation: scrollRightToLeft 15s linear infinite;
        }
        .scroll-box {
            overflow: hidden;
            width: 100%;
            position: relative;
            height: 2.5rem;
        }
    </style>
<body class="bg-gray-100">
@extends('layouts.app')
@section('content')
<div class="container py-4">
    {{-- Top Controls --}}
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between mb-4">
        <div class="mb-2">
            <a href="{{ route('waiting.list') }}" class="btn btn-primary">Waiting List</a>
        </div>
        <form action="{{ route('appointment_search') }}" method="POST" class="d-flex align-items-center mb-2">
            @csrf
            <input type="search" name="keyword" id="keywordInput" class="form-control mr-2 mb-3" placeholder="Type Name or Phone Number" style="width:40dvh; font-size:12px;">
            <button type="submit" class="btn btn-primary mr-2" id="searchBtn" disabled><i class="fas fa-search"></i></button>
            <a href="{{ route('home') }}" class="btn btn-primary"><i class="fas fa-repeat"></i></a>
        </form>
        <div class="mb-2">
            <a href="{{ route('finished.list') }}" class="btn btn-success">Completed</a>
        </div>
    </div>
    @error('keyword')
    <div class="alert alert-danger">{{ $message }}</div>
    @enderror
<div class="mt-1 mb-2 px-3">
    <h5 id="greetingText" class="font-weight-bold text-primary"></h5>
</div>
    {{-- Appointment Box --}}
    <div class="row">
        <div class="col-12">
            <div class="carousel slide" id="myCarousel" data-ride="carousel" data-interval="false">
                <div class="carousel-inner py-2" style="background-color: #ecf1f5; border-radius: 20px;">
                    @if($appointments->isEmpty())
                    <div class="carousel-item active text-center">
                            <div class="scroll-box">
                                <h4 class="scrolling-text">No Appointments Available Today...</h4>
                            </div>
                        </div>
                    @else
                        @foreach($appointments as $index => $p)
                            <!--<div class="carousel-item {{ $index == 0 ? 'active' : '' }}">-->
                            <!--    <div class="form-group pt-4">-->
                            <!--        <div class="row bg-light mx-3 mb-3 p-3 rounded">-->
                            <!--            <div class="col-md-4 font-weight-bold">Appointment Number</div>-->
                            <!--            <div class="col-md-8">-->
                            <!--                <input type="text" value="{{ $p->appointment_no }}" class="form-control-plaintext" readonly>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--        <div class="row bg-light mx-3 mb-4 p-3 rounded">-->
                            <!--            <div class="col-md-4 font-weight-bold">Patient Name</div>-->
                            <!--            <div class="col-md-8">-->
                            <!--                <input type="text" value="{{ $p->patientname ?? 'N/A' }}" class="form-control-plaintext" readonly>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--        <div class="text-center mb-4">-->
                            <!--                    <button class="btn btn-secondary mx-2" onclick="$('#myCarousel').carousel('prev')">⬅️ Previous</button>-->

                            <!--            <a href="{{ route('view_patient_details', $p->patientid) }}" class="btn btn-info px-4 rounded-pill">Enter</a>-->
                            <!--                    <button class="btn btn-secondary mx-2" onclick="$('#myCarousel').carousel('next')">Next ➡️</button>-->

                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                         <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
    <div class="d-flex justify-content-between align-items-center ">
        <button class="btn" onclick="$('#myCarousel').carousel('prev')">

        </button>

        <div class="d-flex flex-column flex-md-row align-items-center gap-3">
            <div class="text-center mr-4">
                <strong>Appointment No:</strong>
                <div>{{ $p->appointment_no }}</div>
            </div>
            <div class="text-center mr-4">
                <strong>Patient Name:</strong>
                <div>{{ $p->patientname ?? 'N/A' }}</div>
            </div>
            <div class="text-center">
                <a href="{{ route('view_patient_details', $p->patientid) }}" class="btn btn-primary px-4 rounded-pill mt-3">Enter</a>
            </div>
        </div>

        <button class="btn" onclick="$('#myCarousel').carousel('next')">


        </button>
    </div>
</div>


                        @endforeach
                    @endif
                </div>
@if($appointments->count() > 1)
    <a class="carousel-control-prev d-flex flex-column align-items-center" href="#myCarousel" role="button" data-slide="prev">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="black" class="bi bi-caret-left-fill" viewBox="0 0 16 16">
            <path d="M10 3.204v9.592a.5.5 0 0 1-.777.416l-6-4.796a.5.5 0 0 1 0-.832l6-4.796a.5.5 0 0 1 .777.416z"/>
        </svg>
        <h6 style="color: black; margin-top: 4px;">Previous</h6>
    </a>

    <a class="carousel-control-next d-flex flex-column align-items-center" href="#myCarousel" role="button" data-slide="next">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="black" class="bi bi-caret-right-fill" viewBox="0 0 16 16">
            <path d="M6 12.796V3.204a.5.5 0 0 1 .777-.416l6 4.796a.5.5 0 0 1 0 .832l-6 4.796A.5.5 0 0 1 6 12.796z"/>
        </svg>
        <h6 style="color: black; margin-top: 4px;">Next</h6>
    </a>
@endif

            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="d-flex flex-wrap justify-content-center my-4">
        <a href="{{ route('patientaddview') }}" class="btn btn-info mx-2 mb-2 px-4" style="border-radius: 5px;">+ Add New Patient</a>
        <a href="{{ route('addAppoinmentWithId') }}" class="btn btn-success mx-2 mb-2 px-4" style="border-radius: 5px;">🗓️ Add Appointment</a>
    </div>

<div class="row text-center mb-4">
    {{-- Patients --}}
    <div class="col-6 col-md-3 mb-3">
        <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
            <div class="d-flex align-items-center justify-content-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="black" class="mr-2" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0-0.001-6.001A3 3 0 0 0 8 8z"/>
                </svg>
                <h6 class="mb-0">Patients</h6>
            </div>
            <h3 class="text-dark"><b>{{ $patient_count ?? 0 }}</b></h3>
        </div>
    </div>

    {{-- Appointments --}}
    <div class="col-6 col-md-3 mb-3">
        <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
            <div class="d-flex align-items-center justify-content-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="black" class="mr-2" viewBox="0 0 16 16">
                    <path d="M3.5 0a.5.5 0 0 0 0 1H4v1h8V1h.5a.5.5 0 0 0 0-1h-9zM4 14a2 2 0 0 1-2-2V4h12v8a2 2 0 0 1-2 2H4z"/>
                </svg>
                <h6 class="mb-0">Appointments</h6>
            </div>
            <h3 class="text-dark"><b>{{ $appointments->count() ?? 0 }}</b></h3>
        </div>
    </div>

    {{-- Waiting --}}
    <div class="col-6 col-md-3 mb-3">
        <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
            <div class="d-flex align-items-center justify-content-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="black" class="mr-2" viewBox="0 0 16 16">
                    <path d="M8 3.5a.5.5 0 0 1 .5.5v4h3a.5.5 0 0 1 0 1H8a.5.5 0 0 1-.5-.5V4a.5.5 0 0 1 .5-.5z"/>
                    <path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm0-1A7 7 0 1 0 8 1a7 7 0 0 0 0 14z"/>
                </svg>
                <h6 class="mb-0">Waiting</h6>
            </div>
            <h3 class="text-dark"><b>{{ $waiting_count ?? 0 }}</b></h3>
        </div>
    </div>

    {{-- Completed --}}
    <div class="col-6 col-md-3 mb-3">
        <div class="p-3 shadow-sm bg-white" style="border-radius:20px">
            <div class="d-flex align-items-center justify-content-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="black" class="mr-2" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.354 11.354a.5.5 0 0 0 .708 0L11.207 7.21a.5.5 0 1 0-.707-.707L7 10.293 5.146 8.439a.5.5 0 1 0-.707.707l1.915 1.914z"/>
                </svg>
                <h6 class="mb-0">Completed</h6>
            </div>
            <h3 class="text-dark"><b>{{ $completed_count ?? 0 }}</b></h3>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius:20px">
                <div class="card-body">
                    <h6>Appointments Over Last 6 Months</h6>
                    <canvas id="appointmentBarChart" height="150"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card" style="border-radius:20px">
                <div class="card-header">
                    <h6 class="mb-0">Today's Investigations (Max 6)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">Patient Name</th>
                                    <th scope="col">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($investigationDel as $investigation)
                                <tr>
                                    <td>{{ $investigation->patient->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($investigation->appointment_date)->format('Y-m-d') }}</td>
                                </tr>
                                @endforeach
                                @if($investigationDel->isEmpty())
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No investigations for today.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const hours = new Date().getHours();
        let greeting;
        let emoji;

        if (hours < 12) {
            greeting = "Good Morning";
            emoji = "🌅";
        } else if (hours < 18) {
            greeting = "Good Afternoon";
            emoji = "☀️";
        } else {
            greeting = "Good Evening";
            emoji = "🌙";
        }

        const userName = "{{ Auth::user()->name ?? 'Doctor' }}";
        const greetingText = `${emoji} ${greeting}, Dr. ${userName}`;
        
        // Create greeting container if not present
        if (!document.getElementById("greetingText")) {
            const container = document.createElement("div");
            container.className = "my-3 px-3";
            container.innerHTML = `<h5 id="greetingText" class="font-weight-bold text-primary"></h5>`;
            document.querySelector(".container.py-4")?.prepend(container);
        }

        document.getElementById("greetingText").textContent = greetingText;
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const keywordInput = document.getElementById('keywordInput');
        const searchBtn = document.getElementById('searchBtn');

        // Initial state
searchBtn.disabled = keywordInput.value.length === 0;

        // Enable button if input has value
        keywordInput.addEventListener('input', function () {
            searchBtn.disabled = keywordInput.value.trim().length === 0;
        });

        keywordInput.focus();

        new Chart(document.getElementById('appointmentBarChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels ?? []) !!},
                datasets: [{
                    label: 'Appointments',
                    data: {!! json_encode($appointmentCounts ?? []) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        new Chart(document.getElementById('appointmentPieChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Waiting', 'Completed'],
                datasets: [{
                    data: [{{ $waiting_count ?? 0 }}, {{ $completed_count ?? 0 }}],
                    backgroundColor: ['#ffc107', '#28a745']
                }]
            },
            options: { responsive: true }
        });
    });
</script>


</body>
</html>
