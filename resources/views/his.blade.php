<!DOCTYPE html>
<html lang="en">
<head>
    @include('header')
@include('header')
    <title>Patient History</title>
    <style>
        .history-tile {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: linear-gradient(to bottom right, #f5f7fa, #c3cfe2);
            border: none;
            border-radius: 15px;
        }

        .history-tile:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .history-title {
            font-weight: 600;
            font-size: 1.25rem;
            color: #333;
        }
    </style>
</head>
<body>
@extends('layouts.app')
@section('content')

<div class="container mt-4">
    <a href="{{ route('patient_list.view') }}" class="btn btn-info btn-sm mb-4"><b>← Back</b></a>

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <a href="{{ route('investigationhistory', ['id' => $id]) }}" class="text-decoration-none">
                <div class="card history-tile p-4">
                    <div class="card-body text-center">
                        <h4 class="history-title">🧪 Investigation History</h4>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-5">
            <a href="{{ route('medicalhistory', ['id' => $id]) }}" class="text-decoration-none">
                <div class="card history-tile p-4">
                    <div class="card-body text-center">
                        <h4 class="history-title">🩺 Medical History</h4>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-5">
            <a href="{{ route('drughistory', ['id' => $id]) }}" class="text-decoration-none">
                <div class="card history-tile p-4">
                    <div class="card-body text-center">
                        <h4 class="history-title">💊 Drug History</h4>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-5">
            <a href="{{ route('investigation_history', ['id' => $id]) }}" class="text-decoration-none">
                <div class="card history-tile p-4">
                    <div class="card-body text-center">
                        <h4 class="history-title">📋 Patient Profile</h4>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

@endsection
@include('footer')
</body>
</html>
