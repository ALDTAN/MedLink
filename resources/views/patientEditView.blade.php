<!DOCTYPE html>
<html lang="en">

<head> @include('header') <title></title>
    <style>
        .lsize{
            font-size: 14px;
        }
        </style>
</head>

<body class="g-sidenav-show  bg-gray-100">
    @extends('layouts.app')
    @section('content')
        <div class="container">
            <div class="row">
                
                
                
                @foreach ($patients as $patient)
                    <a href="{{ route('view_patient_details', $patient->id) }}"> <button style="border-radius:5px;" type="button" class="btn  btn-info btn-sm"><b> Back to Dashboard </b></button></a>
                            
                            

                    <div class="col-11" style="height: 350px;margin: 10px;background-color: #c6d9e6;">
                        <form action="{{ route('patientupdate', $patient->id) }}" class="row g-3 needs-validation"
                            method="POST">
                            @csrf
                            <div class="col-md-2">
                                <label for="validationCustom01" class="form-label lsize">Title</label>
                                <select style="font-size: 12px;" class="form-control" id="title" name="title">
                                    @foreach ($titles as $title)
                                        <option {{ $patient->title == $title->id ? 'selected' : '' }}
                                            value="{{ $title->id }}">{{ $title->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Existing Family Name</label>
                                <select style=" font-size: 12px; background-color: #dbe9ee;" onchange="familyName()"
                                    style=" font-size: 12px;" class="form-control" id="family_names" name="family_names"
                                    rows="4">
                                    @foreach ($famname as $famnam)
                                        <option {{ $patient->family_name == $famnam->family_name ? 'selected' : '' }}
                                            value="{{ $famnam->family_name }}">{{ $famnam->family_name }}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">New Family Name</label>
                                <input style=" font-size: 12px;" type="text" class="form-control" id="family_name" name="family_name"
                                    value="{{ $patient->family_name }}" >
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize"> Name</label>
                                <input type="text" style=" font-size: 12px;"class="form-control" id="name"
                                    name="name" placeholder="Name of the Patient" value="{{ $patient->name }}" >
                            </div>
                            <div class="col-md-2">
                                <label for="validationCustom02" class="form-label lsize">NIC</label>
                                <input style=" font-size: 12px;" type="text"
                                    class="form-control" id="nic" name="nic"
                                    placeholder="National Identity Card No" value="{{ $patient->nic }}" >
                            </div>

                            <div class="col-md-2">
                                
                                <label for="validationCustom02" class="form-label lsize">Birthday(month/year)</label>
@if ($patient->birthday)
        @php
            $formattedDate = date('Y-m', strtotime($patient->birthday));
        @endphp
        <input style="font-size: 12px;" type="month" class="form-control" id="birthday"
            name="birthday" value="{{ $formattedDate }}" >


    @else
        {{-- If $patient->birthday is null, display an empty input field --}}
        <input style="font-size: 12px;" type="month" class="form-control" id="birthday"
            name="birthday" value="" >

    @endif
                            </div>
                            <div class="col-md-3">
    <label for="validationCustom02" class="form-label lsize">Gender</label>
    <select style="font-size: 12px;" class="form-select" id="gender" name="gender">
        <option value="Male" <?php if ($patient->gender == "Male") echo "selected"; ?>>Male</option>
        <option value="Female" <?php if ($patient->gender == "Female") echo "selected"; ?>>Female</option>
    </select>
</div>

                            <div class="col-md-4">
                                <label for="validationCustom02" class="form-label lsize">Address</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="address" name="address" placeholder=" Address of the Patients"
                                            value="{{ $patient->address }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Mobile Number</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="mobile" name="mobile" placeholder="Mobile"
                                            value="{{ $patient->mobile }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">E-mail </label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="email" class="form-control"
                                            id="email" name="email" placeholder="Valid Email Address"
                                            value="{{ $patient->email }}">
                                    </div>
                                </div>
                            </div>
<div class="col-md-4">
                                <label for="validationCustom02" class="form-label lsize">Height</label>
                                <div class="row mb-1">

                                    <div class="col-sm-11">
                                        <label style="font-size: 12px;">Feets</label> <input style=" font-size: 12px; width: 30px;"
                                            type="number" style= "margin-left: 0px; " id="height_feets"
                                            name="height_feets" placeholder="Height in Feets"
                                            value="{{ $patient->height_feets }}" step="0.1" min="0"
                                            max="100">
                                        <label style="font-size: 12px;">Inches</label><input style=" font-size: 12px; width: 30px;"
                                            type="number" style= "margin-left: 50px;" id="height_inches"
                                            name="height_inches" placeholder="Inches"
                                            value="{{ $patient->height_inches }}" step="0.1" min="0"
                                            max="100">
                                        <label style="font-size: 12px;">Centimeters</label> <input
                                            style=" font-size: 12px; width: 30px;" type="number" style= "margin-left: 50px;"
                                            id="height_cen" name="height_cen" placeholder="Height in Centimeters"
                                            value="{{ $patient->height_cen }}" step="0.1" min="0"
                                            max="500">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="validationCustom02" class="form-label lsize">Weight</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="number" class="form-control"
                                            id="weight" name="weight" placeholder="Weight in KGs"
                                            value="{{ $patient->weight }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">PHC</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="pmh" name="pmh" placeholder="Past Medical History"
                                            value="{{ $patient->pmh }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Occupation</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            value="-" id="occupation" name="occupation"
                                            placeholder="Job Profession" value="{{ $patient->occupation }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Allergies</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="allergies" name="allergies"
                                            placeholder="Allergies" value="{{ $patient->allergies }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="row mb-1 mt-4">
                                    <button type="submit"
style="border-radius:5px;"
                                        class="btn  btn-info btn-sm"><b> Edit Patient</b></button>
                                </div>
                            </div>

                        </form>
                @endforeach

            </div>
        </div>
        </div>
    @endsection
    @include('footer')
</body>
<script>
    function familyName() {
        let x = document.getElementById("family_names").value;
        document.getElementById('family_name').value = x;
    }
    document.addEventListener("DOMContentLoaded", function () {
        // Focus on the 'title' select element
        document.getElementById("title").focus();
    });
    $(document).ready(function () {
        $('#title').on('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        var dataInput = document.getElementById('family_names');
        dataInput.focus();
    }
});
$('#family_names').on('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        var dataInput = document.getElementById('family_name');
        dataInput.focus();
    }
});

            $('input[name="family_name"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('name');
                    dataInput.focus();
                }
            });
            $('input[name="name"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('nic');
                    dataInput.focus();
                }
            });
            $('input[name="nic"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('birthday');
                    dataInput.focus();
                }
            });
            $('input[name="birthday"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('gender');
                    dataInput.focus();
                }
            });

            $('#gender').on('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        var dataInput = document.getElementById('address');
        dataInput.focus();
    }
});
            $('input[name="address"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('mobile');
                    dataInput.focus();
                }
            });
            $('input[name="mobile"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('email');
                    dataInput.focus();
                }
            });
            $('input[name="email"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('height_feets');
                    dataInput.focus();
                }
            });
            $('input[name="height_feets"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('height_inches');
                    dataInput.focus();
                }
            });
            $('input[name="height_inches"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('height_cen');
                    dataInput.focus();
                }
            });
            $('input[name="height_cen"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('weight');
                    dataInput.focus();
                }
            });
            $('input[name="weight"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('occupation');
                    dataInput.focus();
                }
            });
            $('input[name="occupation"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('allergies');
                    dataInput.focus();
                }
            });
        });

</script>

</html>
