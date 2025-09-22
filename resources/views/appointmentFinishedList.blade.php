<!DOCTYPE html>
<html lang="en">

<head> @include('header') <title></title>

</head>

<body class="g-sidenav-show  bg-gray-100">
    @extends('layouts.app')
    @section('content')
        <div class="container">
            <div class="row mt-5">
                <a href="{{ route('home') }}"><button
style="border-radius:5px;"                        type="button" class="btn  btn-info btn-sm"><b>Home</b></button></a>

                <div class="col-12 overflow-y-scroll" style="height: 70vh;">
                    <div class="card-body">
                        <table id="example1" class="table table-bordered">
                            <thead>
                                <tr style="font-size: 14px; background-color: #B4CAEB;">
                                    <th scope="col">Appointment No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($finished_list as $finished)
                                    <tr style="font-size: 13px;">
                                        <td>{{ $finished->appointment_no }}</td>
                                        <td>{{ $finished->patientname }}</td>
                                        <td><a href="{{ route('view_patient_details', $finished->patient_id) }}">
                                                <button type="button" class="btn btn-primary btn-sm mr-5">Enter</button>
                                            </a>
                                            <a href="{{ route('printOPd', $finished->patient_id) }}">
                                                <button type="button" class="btn btn-success btn-sm">Print</button>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-12">
                                {{ $finished_list->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endsection
    @include('footer')
</body>

</html>
