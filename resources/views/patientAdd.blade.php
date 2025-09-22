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
        <div class="container" >
            <div class="row">
               

                <a href="{{ route('patient_list.view') }}"> <button style="border-radius:5px;" type="button"
                        class="btn  btn-info btn-sm"><b> View Patient List</b></button></a>
                        
                        
                            
                    <div class="col-11" style="height: 350px;margin: 10px;background-color: #c6d9e6; max-width:100%;height:auto;">
                            <form action="{{ route('patient.add') }}" method="POST" class="row g-3 needs-validation" id="form">

                            @csrf
                            <div class="col-md-2">
                                <label for="validationCustom01" class="form-label lsize">Title</label>
                                <select style="font-size: 12px;" class="form-control" id="title" name="title">
                                    @foreach ($titles as $title)
                                        <option 
                                            value="{{ $title->id }}">{{ $title->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Existing Family Name</label>
                                <select style=" font-size: 12px; background-color: #dbe9ee;" onchange="familyName()"
                                    style=" font-size: 12px;" class="form-control" id="family_names" name="family_names"
                                    rows="4">
                                    <option value="" selected>-</option>

                                    @foreach ($familyNames as $familyName)
    <option value="{{ $familyName }}">{{ $familyName }}</option>
@endforeach


                                </select>

                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">New Family Name</label>
                                <input style=" font-size: 12px;" type="text" class="form-control" id="family_name" name="family_name"
                                    >
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize"> Name</label>
                                <input type="text" style=" font-size: 12px;"class="form-control" id="name"
                                    name="name" placeholder="Name of the Patient" required>
                            </div>
                        
                            <div class="col-md-2">
                                <label for="validationCustom02" class="form-label lsize">Gender</label>
                                <select style="font-size: 12px;" class="form-control"  id="gender" name="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="validationCustom02" class="form-label lsize">Birthday</label>
                                <input style=" font-size: 12px;" type="month" class="form-control" id="birthday"
                                    name="birthday">
                            </div>

                            <div class="col-md-1">
                                <label for="validationCustom02" class="form-label lsize"> Age</label>
                                <input type="text" style=" font-size: 12px;"class="form-control" id="age"
                                    name="age" placeholder="Age">
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Address</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="address" name="address" placeholder=" Address of the Patients"
                                            >
                                    </div>
                                </div>
                            </div>
                                <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">NIC</label>
                                <input style=" font-size: 12px;" type="text"
                                    class="form-control" id="nic" name="nic"
                                    placeholder="National Identity Card No" >
                            </div>
                            <div class="col-md-3 mt-6">
                                <label for="validationCustom02" class="form-label lsize">Mobile Number</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            id="mobile" name="mobile" placeholder="Mobile"
                                             >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mt-6">
                                <label for="validationCustom02" class="form-label lsize">E-mail </label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="email" class="form-control"
                                            id="email" name="email" placeholder="Valid Email Address"
                                            >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-6">
                                <label for="validationCustom02" class="form-label lsize">Height</label>
                                <div class="row mb-1">

                                    <div class="col-sm-10">
                                        <label style="font-size: 12px;">Feets</label> <input style=" font-size: 12px; width: 50px;"
                                            type="number" style= "margin-left: 0px; " id="height_feets"
                                            name="height_feets" placeholder="Height in Feets"
                                            step="0.1" min="0"
                                            max="100">
                                        <label style="font-size: 12px;">Inches</label><input style=" font-size: 12px; width: 50px;"
                                            type="number" style= "margin-left: 50px;" id="height_inches"
                                            name="height_inches" placeholder="Inches"
                                            step="0.1" min="0"
                                            max="100">
                                        <label style="font-size: 12px;">Centimeters</label> <input
                                            style=" font-size: 12px; width: 50px;" type="number" style= "margin-left: 50px;"
                                            id="height_cen" name="height_cen" placeholder="Height in Centimeters"
                                            step="0.1" min="0"
                                            max="500">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Weight</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="number" class="form-control"
                                            id="weight" name="weight" placeholder="Weight in KGs"
                                            >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Occupation</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                            value="-" id="occupation" name="occupation"
                                            placeholder="Job Profession">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label for="validationCustom02" class="form-label lsize">Allergies</label>
                                <div class="row mb-1">
                                    <div class="col-sm-10">
                                        <input style=" font-size: 12px;" type="text" class="form-control"
                                             id="allergies" name="allergies"
                                            placeholder="Allergies" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <!-- <div class="row mb-1 mt-4"> -->
                                    <button type="submit"
                                        style="border-radius:5px;"
                                        class="btn  btn-primary btn-sm mt-4" id="submitBtn"><b> Add Patient</b></button>
                                <!-- </div> -->
                            </div>

                        </form>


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

                    var dataInput = document.getElementById('gender');
                    dataInput.focus();
                }
            });
            $('input[name="nic"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('mobile');
                    dataInput.focus();
                }
            });
            $('input[name="age"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('address');
                    dataInput.focus();
                }
            });
            $('input[name="birthday"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('age');
                    dataInput.focus();
                }
            });
            $('#gender').on('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();

        var dataInput = document.getElementById('birthday');
        dataInput.focus();
    }
});
            $('input[name="address"]').last().on('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    var dataInput = document.getElementById('nic');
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
                function submitForm(){
            const myModal = silverBox({
            title: {
                text: 'Confirmation',
                alertIcon: 'question',
            },
            html: 'Are you sure you want to proceed?',
            confirmButton: {
                text: 'Confirm',
                onClick: function () {
                    document.getElementById("form").submit();
                },
            },
            denyButton: {
                text: 'Cancel',
                onClick: function () {
                    event.preventDefault();
                },
            },
            onClose: function () {
                event.preventDefault();
            },
            theme: "dark",
        });
        }
</script>
<script>
    $(document).ready(function() {
        $("#form").on("submit", function() {
            $("#submitBtn").prop("disabled", true);
        });
    });
</script>
</html>
