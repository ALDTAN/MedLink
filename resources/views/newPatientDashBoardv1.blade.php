


<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Doctor Screen</title>
    @include('header')
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <style>
        .dropbtn {
            background-color: #04AA6D;
            color: white;
            padding: 2px;
            font-size: 12px;
            border: none;
            cursor: pointer;
        }

        .dropbtn:hover,
        .dropbtn:focus {
            background-color: #3e518e;
        }

        #myInput {
            box-sizing: border-box;
            background-image: url('searchicon.png');
            background-position: 14px 12px;
            background-repeat: no-repeat;
            font-size: 12px;
            padding: 14px 20px 12px 45px;
            border: none;
            border-bottom: 1px solid #ddd;
        }

        #myInput:focus {
            outline: 3px solid #ddd;
        }

        4 .dropdown {
            position: relative;
        }

        .dropdown-content {
            position: absolute;
            background-color: #f6f6f6;
            overflow: auto;
            border: 1px solid #ddd;
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
        }

        .dropdown a:hover {
            background-color: #ddd;
        }

        .show {
            display: block;
        }




        .flex-container-extend {
            display: flex;
            background-color: #b2d8e5;
            width: 100%;
            border-radius: 12px;
        }

        .flex-container-extend>div {
            color: black;
            text-align: center;
            line-height: 9px;
            font-size: 12px;
            border-radius: 12px;
            height: 400px;
        }

        .flex-container-extend>div>div {
            color: black;
            text-align: center;
            height: 400px;
            font-size: 12px;
            border-radius: 12px;
            margin: 1px;

        }

        .container-fluid-extend {
            width: 100%;


        }


        .card {
            box-shadow: none;
            -webkit-box-shadow: none;
            -moz-box-shadow: none;
            -ms-box-shadow: none
        }


        p {
            font-size: 0.875rem;
            margin-bottom: .2rem;
            line-height: 0.8rem
        }


        .table,
        .jsgrid .jsgrid-table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 0rem;
            background-color: transparent
        }




        .container-fluid {
            margin-top: 0px;
            overflow-x: hidden;
        }

        .popup {
            display: none;
            position: fixed;
            height: 20dvh;
            width: 90dvh;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        /* Styles for the close button */
        .close {
            position: absolute;
            top: 10px;
            right: 10px;
            g cursor: pointer;
        }

        #selectedItems {
            font-size: 12px;
        }
.modal {
            display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    padding: 20px;
            
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content {
  background-color: #fefefe;
  margin: 15% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 50%; /* Could be more or less, depending on screen size */
  height: 35dvh; /* Adjust as needed */
}

/* The Close Button */
.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}



        */
    </style>
</head>

<body class="bg-gray-100">
    @extends('layouts.app')
    @section('content')
        @foreach ($patientDtl as $p)
            <!--Pop up message assign old user-->
            <div class="popup" id="updatePopup">
                <!-- Close button -->
                <span class="close" id="closePopup">&times;</span>
<form action="{{ route('updateFingerprints', $p->id)}}" method="POST" onsubmit="return validateForm()">
                    @csrf
                    <input type="hidden" name="newUserId" value="{{ $p->id }}" id="user_id"><br>
                    <div class="col">
                        <label>Please select old name:</label>
                        <div class="row">
                            <div class="col-9">
                                <select style="font-size: 12px;" class="form-control" id="name" name="oldUserId">
                                    <option value="">Select an option</option>
                                    @foreach ($names as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3">
                                <input type="submit" name="submit" 
                                    style="border-radius: 15px; margin-bottom: 0px; background-image: linear-gradient(to bottom, #7900ff, #2b8ffc);color:#FFFFFF;">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <form action="{{ route('appoinmentfinished', $p->id) }}" method="POST" onsubmit="return confirmSubmit()" id="form1">
                @csrf
                <input type="hidden" id="patient_id" name="patient_id" value="{{ $p->id }}">
                <!--View start -->
                <div class="container-fluid">
                    <div class="row justify-content-start">
                        <div class="col-12">
                            <div class="container-fluid p-4" style="background-color:#FFFFFF; border-radius:10px;">
                                <!-- Patient Name and History buttons-->
                                <div
                                    class="d-flex gap-2 flex-column flex-md-row align-items-center justify-content-between">
                                    <!--Patient name and Family name-->
                                    <div class="d-flex flex-column flex-lg-row gap-2 align-items-cente ml-3">
                                        <i class="fa fa-user-o mt-2" style="font-size:16px;"></i>patient
                                            <b>{{ $p->name }}</b>
                                        <button type="button"
                                            onclick="submitForm('{{ $p->family_name }}', '{{ $p->id }}')"
                                            
                                            class="btn btn-primary btn-sm" disabled><b>{{ $p->family_name }}</b></button>
                                    </div>
                                    <div
                                        class="d-flex flex-column flex-lg-row align-items-center justify-content-center gap-2">
                                        <div class="d-flex flex-column flex-md-row align-items-center gap-2">
                                            <!--Investigation History Button-->
                                            <div>
                                                <a href="{{ route('investigationhistory', ['id' => $p->id]) }}"><button
                                                        type="button" class="btn btn-primary btn-sm"
                                                       ><b>
                                                            Investigation History</b></button></a>
                                            </div>
                                            <!--Medical History Button-->
                                            <div>
                                                <a href="{{ route('medicalhistory', ['id' => $p->id]) }}"><button
                                                        type="button" class="btn btn-primary btn-sm "
                                                        ><b>
                                                            Medical History</b></button></a>
                                            </div>
                                            <!--Drugs History Button-->
                                            <div>
                                                <a href="{{ route('drughistory', ['id' => $p->id]) }}"><button
                                                        type="button" class="btn btn-primary btn-sm "
                                                        ><b>
                                                            Drugs history </b></button></a>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column flex-md-row align-items-center gap-2">
                                            <!--Patient Profile Button-->
                                            <div>
                                                <a href="{{ route('investigation_history', ['id' => $p->id]) }}"><button
                                                        type="button" class="btn btn-primary btn-sm "
                                                        >
                                                        <b>Patient Profile</b></button></a>
                                            </div>
                                            <div>
                                            <!--<button type="button" class="btn btn-primary btn-sm "-->
                                            <!--         disabled>-->
                                            <!--        <b>Medical Certificate</b></button>-->
                                            </div>
                                            <!--Assign to Old User Button-->
                                            <div>
                                                <button type="button" class="btn btn-primary btn-sm " id="openPopup"
                                                    >
                                                    <b>Assign old user</b></button>
                                            </div>
                                            <!--Key Functions-->
            <script>
    document.addEventListener('keydown', function(event) {
    // Press F1 Button
    if (event.keyCode === 112) {
        event.preventDefault();

                // Get the input element
                var dataInput = document.getElementById('investi');

                // Focus on the input field
                dataInput.focus();
    } 
    // Press F2 Button
    else if (event.keyCode === 113) {
        event.preventDefault();

                // Get the input element
                var dataInput = document.getElementById('investigation_details');

                // Focus on the input field
                dataInput.focus();
    }
    // Press F3 Button
    else if (event.keyCode === 114) {
        event.preventDefault();

// Get the input element
var dataInput = document.getElementById('clinicalInput');

// Focus on the input field
dataInput.focus();
    }
    // Press F4 Button
    else if (event.keyCode === 115) {
        event.preventDefault();
// report_medical(age);
                // Get the input element
                var dataInput = document.getElementById('mediTest');

                // Focus on the input field
                dataInput.focus();
    }
    // Press F5 Button
    else if (event.keyCode === 116) {
        event.preventDefault();

                // Get the input element
                var dataInput = document.getElementById('opdInput');

                // Focus on the input field
                dataInput.focus();
    }
    // Press F6 Button
    else if (event.keyCode === 117) {
        event.preventDefault();

// Get the input element
var dataInput = document.getElementById('outInput');

// Focus on the input field
dataInput.focus();
    }
    // Press F7 Button
    else if (event.keyCode === 118) {
        event.preventDefault();

                // Get the input element
                var dataInput = document.getElementById('next_visit_date');

                // Focus on the input field
                dataInput.focus();
    }
    // Press F8  Button
    else if (event.keyCode === 119) {
        event.preventDefault();

                // Get the input element
                var dataInput = document.getElementById('comment');

                // Focus on the input field
                dataInput.focus();
    }
    // Press F9 Button
    else if (event.keyCode === 120) {
        event.preventDefault();
                var dataInput = document.getElementById('amount');
                dataInput.focus();
    }
        //press F10
    else if (event.keyCode === 121) {
        event.preventDefault();

        window.location.href = '{{ route('patienteditview', ['id' => $p->id]) }}';

    }
    // Press F12 Button
    else if (event.keyCode === 123) {
        event.preventDefault();

                submitForm('form1');
    }
    // Press ctrl + u Buttons
    //investigation history
    else if (event.ctrlKey == true && event.key === 'u') {

        window.location.href = '{{ route('investigationhistory', ['id' => $p->id]) }}';

    }
    // Press ctrl + j Buttons
    // medical history
    else if (event.ctrlKey == true && event.key === 'j') {
        window.location.href = '{{ route('medicalhistory', ['id' => $p->id]) }}';

        
}
// Press ctrl + b Buttons
// drug history
else if (event.ctrlKey == true && event.key === 'b') {

    window.location.href = '{{ route('drughistory', ['id' => $p->id]) }}';

}
// Press ctrl + j Buttons
// patient data
else if (event.ctrlKey == true && event.key === 'i') {

    window.location.href = '{{ route('investigation_history', ['id' => $p->id]) }}';

}

});
</script>
            
            
            
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-md-row align-items-center gap-3 ml-2">


    <!-- Patient Details -->
    <div class="container p-lg-2 position-relative" style="background-color:#add8e6; border-radius:10px; min-height: 100px;">
        <div class="d-flex align-items-center">
            <table style="width: 100%; font-size: 12px;">
                <tbody>
                    <tr>
                        <td style="width: 10%;"><b>Age</b></td>
                        <td style="width: 20%;" id="age"></td>
                        <td style="width: 10%;"><b>Gender</b></td>
                        <td style="width: 40%;">: {{ $p->gender }}</td>
                    </tr>
                    <tr>
                        <td><b>Weight</b></td>
                        <td>: {{ $p->weight }}</td>
                        <td><b>Allergies</b></td>
                        <td style="color: {{ $p->allergies ? 'red' : 'inherit' }}">: {{ $p->allergies }}</td>
                    </tr>
                    <tr>
                        <td><b>Address</b></td>
                        <td colspan="3">: {{ $p->address }}</td>
                    </tr>
                    <tr>
                        <td><b>Mobile</b></td>
                        <td>: {{ $p->mobile }}</td>
                        <td><b>PMH</b></td>
                        <td style="color: {{ $p->pmh ? 'red' : 'inherit' }}">: {{ $p->pmh }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Edit Button Positioned at Bottom Right -->
        <div class="position-absolute" style="bottom: 10px; right: 10px;">
            <a href="{{ route('patienteditview', ['id' => $p->id]) }}">
                <button type="button" class="btn btn-primary btn-sm" style="border-radius: 10px;">
                    <b>EDIT</b>
                </button>
            </a>
        </div>
    </div>


<!-- Script to Calculate Age -->
<script>
    function calculateAgeWithMonths(birthday) {
        if (!birthday || birthday === '-') {
            return null;
        }

        const birthDate = new Date(birthday);
        const currentDate = new Date();

        let ageYears = currentDate.getFullYear() - birthDate.getFullYear();
        if (
            currentDate.getMonth() < birthDate.getMonth() ||
            (currentDate.getMonth() === birthDate.getMonth() &&
                currentDate.getDate() < birthDate.getDate())
        ) {
            ageYears--;
        }

        let ageMonths = currentDate.getMonth() - birthDate.getMonth();
        if (ageMonths < 0) {
            ageMonths += 12;
        }

        return { years: ageYears, months: ageMonths };
    }

    const birthday = '{{ $p->birthday }}';
    const fallbackAge = '{{ $p->age }}';
    const age = calculateAgeWithMonths(birthday);

    document.getElementById("age").textContent =
        ": " +
        (age
            ? (age.years + "y " + age.months + "m")
            : (fallbackAge ? fallbackAge + "y" : "-"));
</script>





                                    <!-- Last Visit History -->
<div class="container p-1" style="background-color: #add8e6; border-radius:10px;min-height: 100px;">
    <p style="font-weight: bold; font-size: 12px;">Last Visit Summary</p>

    <div style="font-size: 12px;">
        <table style="width: 100%; font-size: 12px;">
            <tbody>
                <tr style="height: 30px;">
                    <td style="width: 15%; font-weight: bold;">Medical Test</td>
                    <td style="width: 30%;">
                        :
                        @if ($reccomanded_medical_test)
                            @foreach ($reccomanded_medical_test as $inve)
                                {{ optional($inve)->medical_test }}
                            @endforeach
                        @else
                            Not Available
                        @endif
                    </td>

                    <td style="width: 20%; font-weight: bold;">Investigation Name</td>
                    <td style="width: 35%;">
                        :
                        @if ($investigation_history_show)
                            @foreach ($investigation_history_show as $inven)
                                {{ optional($inven)->investtigation }}
                            @endforeach
                        @else
                            Not Available
                        @endif
                    </td>
                </tr>

                <tr style="height: 30px;">
                    <td style="font-weight: bold;">Last Visit Date</td>
                    <td>
                        :
                        @if ($rinvestigationDel_show)
                            @foreach ($rinvestigationDel_show as $inve)
                                {{ optional($inve)->channel_date }}
                            @endforeach
                        @else
                            Not Available
                        @endif
                    </td>

                    <td style="font-weight: bold;">Comment</td>
                    <td colspan="3">
                        :
                        @if ($rinvestigationDel_show)
                            @foreach ($rinvestigationDel_show as $inve)
                                {{ optional($inve)->comment }}
                            @endforeach
                        @else
                            Not Available
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


                                </div>
                                <!-- Doctor's Data entry container-->

                                <div class="container-fluid p-2 mt-2"
                                    style="background-color: #b2d8e5; border-radius:10px;">

<div class="row container-fluid w-100 g-3">
<div class="col-12 col-sm-6 col-md-6 col-lg-3 d-flex flex-column">

    <div style="height: 50%; padding-bottom: 0.5rem;">
        <div class="p-2 d-flex flex-column" style="background-color: #EBEFF3; border-radius:10px; height: 100%;">
            <div class="text-center">
                <b>PRESENTING COMPLAIN <label for="help">[F1]</label></b>
            </div>

            <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
                <input type="text" id="investi" name="investi" list="invList" class="form-control" onkeypress="investihandleKeyPress(event)" onkeyup="this.value = this.value.toUpperCase();" />
                <button type="button" onclick="addtableInvesti()" class="btn btn-primary btn-sm">+</button>
                <datalist id="invList">
                    @foreach ($diagnostic_categories as $diagnostic)
                    <option value="{{ $diagnostic->category_name }}">
                    @endforeach
                </datalist>
            </div>

            <div class="table-responsive mt-2" style="font-size:13px; flex-grow: 1; overflow-y: auto;">
                <table id="investigationTable" style="width: 100%;">
                    <tbody>
                        @foreach ($investigation_history as $detail)
                        <tr>
                            <td>{{ $detail->investtigation }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-2">
                <textarea title="Press F2" id="investigation_details" onkeyup="this.value = this.value.toUpperCase();" style="line-height: 1.4; font-size: 13px; background-color: white; width: 100%;" rows="3" name="investigation_details" placeholder="Investigation Details" oninput="adjustHeight(this)">@if ($investigationDel->isNotEmpty()){{ $investigationDel->last()->investigation_details }}@endif</textarea>
            </div>
        </div>
    </div>


    <div style="height: 50%; padding-top: 0.5rem;">
        <div class="p-2 d-flex flex-column" style="background-color: #EBEFF3; border-radius:10px; height: 100%;">
<div class="row text-center">
                                                            <div class="col text-start">
                                                                <b>PREVIOUS DRUGS</b>
                                                            </div>
                                                            <div class="col text-end">
                                                               <button type="button" class="btn btn-primary btn-sm"  onclick="transferPreviousDrugsToOPD()" >
  Transfer to OPD
</button>

                                                            </div>
                                                        </div>
            <div class="mt-2" style="flex-grow: 1; overflow-y: auto; border: 1px solid #ddd;">
                <table id="previousDrugsTable" style="width: 100%; font-size: 12px; border-collapse: collapse;">
                    <thead style="position: sticky; top: 0; background-color: #bde0f5; z-index: 1;">
                        <tr>
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Drug Name</th>
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Dose</th>
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Period</th>
                            <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Terms</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($reccomanded_outside_drugs_latest) && $reccomanded_outside_drugs_latest->count() > 0)
                            @foreach ($reccomanded_outside_drugs_latest as $drug)
                                <tr style="background-color: #fff;">
                                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $drug->drug }}</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $drug->dose }}</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $drug->period }}</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $drug->terms }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" style="padding: 8px; text-align: center;">No previous drugs available</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>



    <!-- Column 2 -->
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <!-- Medical Test + Clinical Drugs -->
        <div class="container p-2" style="background-color: #EBEFF3; border-radius:10px;"  style="height:50%">
                                                        <div class=" text-center ">
                                                          <div class="p-2"
                                                        style="background-color: #EBEFF3; border-radius:10px;">
                                                        <!--Topic-->
                                                        <div class="row text-center">
                                                            <div class="col text-start">
                                                                <b>CLINICAL Drugs<label for="help">[F3]</label></b>
                                                            </div>
                                                            <div class="col text-end">
                                                               <button type="button" class="btn btn-primary btn-sm"  onclick="addToOPDTable()" >
  Transfer to OPD
</button>

                                                            </div>
                                                        </div>
                                                        <!-- Input and Add button -->
                                                        <div class="d-flex gap-2 flex-col flex-md-row align-items-center ">
                                                            <div>
                                                                <input type="text" id="clinicalInput" name="out"
                                                                    list="drugList" class="form-control" onkeypress="outhandleKeyPress(event)" onkeyup="this.value = this.value.toUpperCase();"/>
                                                            </div>
                                                            <div>
                                                                <datalist id="drugList">
                                                                    @foreach ($drugs as $drug)
                                                                        <option value="{{ $drug->drug_name }}">
                                                                    @endforeach
                                                                </datalist>
                                                                <button type="button" onclick="addtableclinical()"
                                                                    style="font-size:13px;"
                                                                    class="btn btn-primary btn-m mt-3">+</button>
                                                            </div>
                                                        </div>
                                                        <!-- Clinical Drugs Table -->
                                                        <div class="p-3">
                                                            <div class="table-responsive" style="font-size:13px; height:23dvh; overflow-x: hidden;">
                                                                <table id="clinicalDrugsTable" style="margin-top:5px; width: 100%;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width: 70%;">Drug Name</th>
                                                                            <th style="width: 10%;">Dose</th>
                                                                            <th style="width: 10%;">Terms</th>
                                                                            <th style="width: 10%;">Amount</th>
                                                                            <th style="width: 5%;">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <!-- Rows will be added dynamically here -->
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>



                                                    </div>
                                                        </div>
                      
                                                    {{-- end of wrapper --}}
                                                </div>
                                                <div style="height:50%">
                                                    <!--Medical Test-->
                                                    <div class="p-2 mt-2"
                                                        style="background-color: #EBEFF3; border-radius:10px;">
                                                        <!--Topic-->
                                            
                                                        <div class="row text-center">
                                                            <div class="col text-start">
                                                                <b>MEDICAL TESTS<label for="help">[F4]</label></b>
                                                            </div>
                                                            <div class="col text-end">
                                                                <button type="button" onclick="report_medical(age)" style="border:none; background:none;">
                                                                    <i class="fa fa-print" style="font-size:20px;"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Input and Add button -->
                                                        <div
                                                            class="d-flex flex-column flex-md-row align-items-center gap-2">
                                                            <div>
                                                                <input type="text" id="mediTest" name="mediTest"
                                                                    list="mediList" class="form-control"
                                                                    style="display:inline-flex; align-items:baseline;" onkeypress="meditesthandleKeyPress(event)" onkeyup="this.value = this.value.toUpperCase();">
                                                            </div>
                                                            <div>
                                                                <button type="button" onclick="addtableMedicaltest()"
                                                                    style="font-size:13px;"
                                                                    class="btn btn-primary btn-m mt-3">+</button>
                                                            </div>
                                                            <datalist id="mediList">
                                                                @foreach ($medical_tests as $medical_test)
                                                                    <option value="{{ $medical_test->test_name }}">
                                                                @endforeach
                                                            </datalist>
                                                        </div>
                                                        <!--Mediacl tests table-->
                                                        <div class="p-3">
                                                            <div class="table-responsive"
                                                                style="font-size:13px; height:23dvh; overflow-x: hidden;">
                                                                <table id="listView"
                                                                    style="margin-top:2px; line-height: 1.4; font-size: 13px;">
                                                                    <tbody>
                                                                        <th style="width: 80%;"></th>
                                                                        <th style="width: 10%; "></th>
                                                                        @foreach ($reccomanded_medical_test as $medtest)
                                                                            <tr>
                                                                                <td>{{ $medtest->medical_test }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
    </div>

    <!-- Column 3 -->
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <!-- OPD + Outside Drugs -->
<div class="container p-2" style="background-color: #EBEFF3; border-radius:10px;"  style="height:50%">
                                                        <!--Topic-->
                                                        <div class="row text-center">
                                                            <div class="col text-start mt-3">
                                                                <b>OPD Drugs<label for="help">[F5]</label></b>
                                                            </div>
                                                            <div class="col text-end">
                                                                <button type="button" onclick="report_opd(age ? age : fallbackAge)" style="border:none; background:none;">
                                                                    <i class="fa fa-print" style="font-size:20px;"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Input and Add button -->
                                                        <div
                                                            class="text-center gap-2 d-flex flex-column flex-md-row align-items-center">
                                                            <div>
                                                                <input type="text" id="opdInput" name="opd"
                                                                    list="drugList" class="form-control" onkeypress="opdhandleKeyPress(event) " onkeyup="this.value = this.value.toUpperCase();">
                                                            </div>
                                                            <div>
                                                                <button type="button" onclick="addtableopd()"
                                                                    style="font-size:13px;"
                                                                    class="btn btn-primary btn-m mt-3">+</button>
                                                            </div>
                                                        </div>
                                                        <datalist id="mediList">
                                                            @foreach ($medical_tests as $medical_test)
                                                                <option value="{{ $medical_test->test_name }}">
                                                            @endforeach
                                                        </datalist>
                                                        <!--OPD table-->
                                                         <datalist id="dose">
                                                                <option value="1">
                                                                <option value="1/2">
                                                                <option value="3/4">
                                                                <option value="2/3">
                                                                <option value="1/4">
                                                                <option value="1/3">

                                                        </datalist>
                                                        <div class="p-3">
                                                            <div class="table-responsive"
                                                                style="font-size:13px; overflow-x: hidden;height:23.5dvh; overflow-y: auto;">
                                                                <table id="faqs" style="margin-top:5px; ">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width: 70%;">Drug name
                                                                            </th>
                                                                            <th style="width: 10%;">Dose</th>
                                                                            <th style="width: 10%;">Terms</th>
                                                                            <th style="width: 10%;">Amount</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody style="font-size:13px; line height:1.4px;">
                                                                        @foreach ($reccomanded_opd_drugs as $opddrugs)
                                                                            <tr>
                                                                                <td>{{ $opddrugs->drug }}</td>
                                                                                <td name="opddose[]">{{ $opddrugs->dose }}</td>
                                                                                <td name="opdperiod[]">{{ $opddrugs->terms }}</td>
                                                                                <td name="terms[]">{{ $opddrugs->period}}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <!-- OUT SIDE Drugs-->
                                                <div style="height:50%;">
                                                    <div class="p-2 mt-2"
                                                        style="background-color: #EBEFF3; border-radius:10px;">
                                                        <!--Topic-->
                                                        <div class="row text-center">
                                                            <div class="col text-start">
                                                                <b>OUTSIDE Drugs<label for="help">[F6]</label></b>
                                                            </div>
                                                            <div class="col text-end">
                                                                <button type="button" onclick="report_out(age)" style="border:none; background:none;">
                                                                    <i class="fa fa-print" style="font-size:20px;"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Input and Add button -->
                                                        <div class="d-flex gap-2 flex-col flex-md-row align-items-center ">
                                                            <div>
                                                                <input type="text" id="outInput" name="out"
                                                                    list="drugList" class="form-control" onkeypress="outhandleKeyPress(event)" onkeyup="this.value = this.value.toUpperCase();"/>
                                                            </div>
                                                            <div>
                                                                <datalist id="drugList">
                                                                    @foreach ($drugs as $drug)
                                                                        <option value="{{ $drug->drug_name }}">
                                                                    @endforeach
                                                                </datalist>
                                                                <button type="button" onclick="addtableout()"
                                                                    style="font-size:13px;"
                                                                    class="btn btn-primary btn-m mt-3">+</button>
                                                            </div>
                                                        </div>
                                                        <!--Outside drug table-->
                                                        <div class="p-3">
                                                            <div class="table-responsive"
                                                                style="font-size:13px; height:23dvh; overflow-x: hidden;">
                                                                <table id="table2" style="margin-top:5px;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width: 70%;">Drug name
                                                                            </th>
                                                                            <th style="width: 10%;">Dose</th>
                                                                            <th style="width: 10%;">Terms</th>
                                                                            <th style="width: 10%;">Amount</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($reccomanded_outside_drugs as $outdrugs)
                                                                            <tr>
                                                                                <td>{{ $outdrugs->drug }}</td>
                                                                                <td>{{ $outdrugs->dose }}</td>
                                                                                <td>{{ $outdrugs->terms}}</td>
                                                                                <td name="outterms[]">{{ $outdrugs->period}}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>

    <!-- Column 4 -->
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <!-- Next Visit Date + Remarks + Amounts + Finish -->
        <div class="p-2">

                                                {{-- first section --}}
                                                <div>
                                                    <div class="row text-center">
                                                        <b> NEXT VISIT DATE<label for="help">[F7]</label> </b>
                                                                                                            

                                                    </div>
                                                    <!-- Next visit date input tag-->
                                                    <div class="input-group date" data-provide="datepicker">
                                                        <input type="text" class="form-control" id="next_visit_date"
                                                            placeholder="Select a Date" name="next_visit_date" value="@if ($investigationDel->isNotEmpty()){{ $investigationDel->last()->next_visit_date }}@endif" />
                                                        <div class="input-group-addon">
                                                            <span class="glyphicon glyphicon-th"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- second section --}}
                                                <div>
                                                    <div class="row text-center mt-3">
                                                        <b>Remark<label for="help">[F8]</label></b>
                                                         

                                                    </div>
                                                    <!-- Comment Input Box-->
                                                    <div class="p-2 justify-content-center my-1"
                                                        style="border-radius:10px; background-color: #EBEFF3;">
                                                        <textarea class="mx-1" value="" id="comment" name="comment" rows="10" cols="4" onkeyup="this.value = this.value.toUpperCase();"
                                                            style="line-height: 1.3; width: 96%; background-color: white; border: none;margin-top:1.5px;" >@if ($investigationDel->isNotEmpty()){{ $investigationDel->last()->comment }}@endif</textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="p-2">

                                                {{-- third section --}}
                                                <div class="p-2">
                                                    <!--Amount insert box-->
                                                    <div class="row justify-content-center align-items-center">
                                                        <label for="tname"
                                                            style="text-align:left ; color:white; background-color:#EBEFF3;width: 100%; height:100%; border-radius:10px;">
                                                            <br><label>Drug Amount</label>
                                                                                                                <label for="help">[F9]</label>

                                                            <input step="100" value="@if ($investigationDel->isNotEmpty()){{ $investigationDel->last()->amount }}@endif" id="amount"
                                                                name="amount" type="number" class="form-control"
                                                                style="text-align:left ; margin-bottom:5px;"></label>
                                                    </div>
                                                    <div class="row justify-content-center align-items-center">
                                                        <label for="tname"
                                                            style="text-align:left ; color:white; background-color:#EBEFF3;width: 100%; height:100%; border-radius:10px;">
                                                            <br><label>Doctor Channeling Amount</label>
                                                                                                                <label for="help">[ctrl+m]</label>

                                                            <input step="100" value="@if ($investigationDel->isNotEmpty()){{ $investigationDel->last()->Doctoramount }}@endif" id="Doctoramount"
                                                                name="Doctoramount" type="number" class="form-control"
                                                                style="text-align:left ; margin-bottom:5px;"></label>
                                                    </div>
                                                </div>
                                                {{-- forth --}}
                             

                                                   <div class="row justify-content-center">
                                                   <input type="button" class="btn btn-primary" value="FINISH" id="finishButton" onclick="submitForm('form1')">
                                                   <!--<button type="button" style="background-color:#4DFF98;width: 90%; font-size:18px; color:white; border-radius: 15px; text-shadow: 2px 2px 4px #000000; padding-top: 5px; background-image: linear-gradient(to bottom, #4fdcd7, #52f3bc);" class="btn btn-primary " id="myBtn" >Print Reports</button>-->
                                                    </div>

<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
var close = document.getElementById("close");

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}
close.onclick = function() {
  modal.style.display = "none";
}
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
                                           
                                            </div>
    </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endforeach
 <script>
        // Define patientId at the very beginning of content
        const patientId = @json($patientDtl[0]->id);
    </script>
    @endsection
    @include('footer')
</body>
<script>

// Load clinical drugs on page load
document.addEventListener('DOMContentLoaded', function () {
  loadClinicalDrugs();
});

// Add Clinical Drug
function addtableclinical() {
  const drugName = $('#clinicalInput').val().trim();
  if (!drugName) return alert('Please enter a drug name.');

  // Prevent duplicate entry in table
  let exists = false;
  $('#clinicalDrugsTable tbody tr').each(function () {
    if ($(this).find('td:eq(0)').text().trim().toLowerCase() === drugName.toLowerCase()) {
      exists = true;
      return false;
    }
  });
  if (exists) return alert('Drug already added.');

  // Insert into database
  $.ajax({
    url: '/clinical-drugs',
    type: 'POST',
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    data: {
      patient_id: patientId,
      drug_name: drugName,
      dose: '',
      terms: '',
      amount: ''
    },
    success: function (response) {
      if (response.success) {
        $('#clinicalInput').val('');
        loadClinicalDrugs();
        saveDrugToMasterList(drugName); // optional
      }
    }
  });
}

// Load Drugs for Patient
function loadClinicalDrugs() {
  $.ajax({
    url: `/clinical-drugs/${patientId}`,
    method: 'GET',
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function (drugs) {
      const tbody = $('#clinicalDrugsTable tbody');
      tbody.empty();

      // Fetch terms from the Laravel backend
      const termOptions = @json($terms); // Pass $terms from backend to JS

      drugs.forEach(drug => {
        // Build options dynamically with selected term
        let termSelect = '<select style="font-size:10px;" onchange="updateDrug(' + drug.id + ', \'terms\', this.value)">';
        termOptions.forEach(option => {
          const selected = option.terms === drug.terms ? 'selected' : '';
          termSelect += `<option value="${option.terms}" ${selected}>${option.terms}</option>`;
        });
        termSelect += '</select>';

        tbody.append(`
          <tr>
            <td>${drug.drug_name}</td>
            <td><input value="${drug.dose || ''}" style="font-size:10px;" class="form-control" onchange="updateDrug(${drug.id}, 'dose', this.value)" /></td>
            <td>${termSelect}</td>
            <td><input value="${drug.amount || ''}" style="font-size:10px;" class="form-control" onchange="updateDrug(${drug.id}, 'amount', this.value)" /></td>
            <td><button type="button" style="font-size:10px;" class="btn btn-sm btn-danger mt-3" onclick="deleteDrug(${drug.id})">Delete</button></td>
          </tr>
        `);
      });
    }
  });
}


// Update Dose/Terms/Amount
function updateDrug(id, field, value) {
  $.ajax({
    url: `/clinical-drugs/${id}`,
    type: 'PUT',
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
    data: { [field]: value },
    success: function (response) {
      if (response.success) {
        console.log(`${field} updated`);
      }
    }
  });
}

// Delete Drug
function deleteDrug(id) {
  if (!confirm('Delete this drug?')) return;
  $.ajax({
    url: `/clinical-drugs/${id}`,
    type: 'DELETE',
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
    success: function (response) {
      if (response.success) {
        loadClinicalDrugs();
      }
    }
  });
}

// Optional: Save drug to master list
function saveDrugToMasterList(drugName) {
  const options = $('#drugList option').map(function () {
    return $(this).val().toLowerCase();
  }).get();
  if (!options.includes(drugName.toLowerCase())) {
    $.post('/addDrugnot', { name: drugName });
  }
}

function addToOPDTable() {
    var clinicalRows = $('#clinicalDrugsTable tbody tr');

    if (clinicalRows.length === 0) {
        silverBox({
            alertIcon: "error",
            text: "No Clinical Drugs to transfer",
            centerContent: true,
            cancelButton: {
                text: "OK"
            },
            theme: 'dark'
        });
        return;
    }

    clinicalRows.each(function () {
        var drugName = $(this).find('td:eq(0)').text().trim();
        var dose = $(this).find('td:eq(1) input').val();
        var terms = $(this).find('td:eq(2) select').val();
        var amount = $(this).find('td:eq(3) input').val();

        // Avoid duplicates in OPD table
        var exists = false;
        $('#faqs tbody tr').each(function () {
            var opdDrugName = $(this).find('td:eq(0)').text().trim();
            if (opdDrugName === drugName) {
                exists = true;
                return false;
            }
        });

        if (!exists) {
            var opdRow = `
                <tr>
                    <td>${drugName}<input type="hidden" name="opdid[]" value="${drugName}"></td>
                    <td><input type="text" name="opddose[]" id="clinicalDose" class="form-control" style="font-size:10px;" value="${dose}" list="dose" required></td>
                    <td>
                        <select name="termsOPD[]" style="font-size:10px;" id="clinicalTerms">
                            @foreach ($terms as $term)
                                <option value="{{ $term->terms }}" ${terms === '{{ $term->terms }}' ? 'selected' : ''}>{{ $term->terms }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="opdperiod[]" id="clinicalAmount" class="form-control" style="font-size:10px;" value="${amount}" /></td>
                    <td><button type="button" onclick="deleteRow(this)" class="btn-sm btn-danger" style="font-size:10px;">Delete</button></td>
                </tr>
            `;
            $('#faqs tbody').append(opdRow);
        }
    });


    silverBox({
        alertIcon: "success",
        text: "All Clinical Drugs added to OPD!",
        centerContent: true,
        cancelButton: {
            text: "OK"
        },
        theme: 'dark'
    });
}

function transferPreviousDrugsToOPD() {
    // Select all rows from the Previous Drugs table body
    var previousDrugRows = $('#previousDrugsTable tbody tr');

    // Check if there are any rows to transfer.
    // Also checks for the 'No previous drugs' message row.
    if (previousDrugRows.length === 0 || previousDrugRows.find('td[colspan="4"]').length > 0) {
        silverBox({
            alertIcon: "error",
            text: "No Previous Drugs to transfer.",
            centerContent: true,
            cancelButton: {
                text: "OK"
            },
            theme: 'dark'
        });
        return; // Exit the function
    }

    var drugsAdded = 0;

    // Loop through each row of the Previous Drugs table
    previousDrugRows.each(function() {
        // Extract data from the plain text of the table cells
        var drugName = $(this).find('td:eq(0)').text().trim();
        var dose = $(this).find('td:eq(1)').text().trim();
        var period = $(this).find('td:eq(2)').text().trim();
        var terms = $(this).find('td:eq(3)').text().trim();

        // Avoid adding duplicate drugs to the OPD table
        var exists = false;
        $('#faqs tbody tr').each(function() {
            var opdDrugName = $(this).find('td:eq(0)').text().trim();
            if (opdDrugName === drugName) {
                exists = true;
                return false; // Break the loop
            }
        });

        // If the drug does not already exist in the OPD table, add it
        if (!exists) {
            drugsAdded++;
            // Create the new row for the OPD table using the extracted data
            var opdRow = `
                <tr>
                    <td>${drugName}<input type="hidden" name="opdid[]" value="${drugName}"></td>
                    <td><input type="text" name="opddose[]" class="form-control" style="font-size:10px;" value="${dose}" list="dose" required></td>
                    <td>
                        <select name="termsOPD[]" style="font-size:10px;" >
                            {{-- This Blade loop will render all possible terms from the server --}}
                            @foreach ($terms as $term)
                                {{-- The 'selected' attribute is set if the term from the table matches --}}
                                <option value="{{ $term->terms }}" ${terms === '{{ $term->terms }}' ? 'selected' : ''}>
                                    {{ $term->terms }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="opdperiod[]" class="form-control" style="font-size:10px;" value="${period}" /></td>
                    <td><button type="button" onclick="deleteRow(this)" class="btn-sm btn-danger" style="font-size:10px;">Delete</button></td>
                </tr>
            `;
            // Append the newly created row to the OPD table
            $('#faqs tbody').append(opdRow);
        }
    });

    // Show a success message after the loop has completed
    silverBox({
        alertIcon: "success",
        text: `Added ${drugsAdded} new drug(s) to OPD!`,
        centerContent: true,
        cancelButton: {
            text: "OK"
        },
        theme: 'dark'
    });
}

</script>

<script>
     function report_medical(ageValue) {
    var tableMedical = [];

  let formattedAgeString;

    // Check if the passed value is the calculated age object or the fallback string
    if (typeof ageValue === 'object' && ageValue !== null && ageValue.hasOwnProperty('years')) {
        // It's the age object, format it properly
        formattedAgeString = `${ageValue.years}y ${ageValue.months}m`;
    } else if (ageValue) {
        // It's the fallbackAge string
        formattedAgeString = `${ageValue}y`;
    } else {
        // It's null or empty
        formattedAgeString = '-';
    }

    $('#listView tbody tr').each(function(index, row) {
        var medicalTest = $(row).find('td:eq(0)').text().trim();

        if (medicalTest) {
            var rowData = {
                'medicalTest': medicalTest,
            };
            tableMedical.push(rowData);
        }
    });

    // Check if tableMedical contains any non-empty medical tests
    var hasNonEmptyTests = tableMedical.length > 0;

    if (!hasNonEmptyTests) {
        silverBox({
            alertIcon: "error",
            text: "Medical Test List is empty",
            centerContent: true,
            cancelButton: {
                text: "OK"
            },
            theme: 'dark'
        });
        return;
    }

    var printContent = '';
    printContent += `
        <p style="text-align: center;font-size: 12px;"><b>SUWA SEWANA MEDICAL CENTER</b><br>
        No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
        Hotline:- 045 22 75 111/ 070 62 22 300<br>
        Email:- suwasewanatreat@gmail.com<br>
        ---------------------------------------------------<br>
</p>`;
                @foreach ($patientDtl as $p)

 printContent += `
 <p style=" font-size: 11px;">Name of Patient:{{$p->name}}</p>
  <p style=" font-size: 11px;">Date : {{ date('Y-m-d') }}</p>
  <p style=" font-size: 11px;">Age : ${formattedAgeString}</p>

                
                `;
                @endforeach
    printContent += '<table style="width: 100%; border-collapse: collapse; font-size: 12px;"><thead><tr>';
    printContent += '<th style="border: none;">Medical Tests</th>';
    printContent += '</tr></thead><tbody>';

    tableMedical.forEach(function(row) {
        printContent += '<tr>';
        printContent += '<td style="border: none;text-align:center;">' + row.medicalTest + '</td>';
        printContent += '</tr>';
    });

    printContent += '</tbody></table>';
    printContent += `
        <p style="text-align: center;font-size: 12px;">---------------------------------------------------</p>
        <p style="text-align: center;font-size: 12px;">© Copyright Medlink. All Rights Reserved</p>`;

    var printWindow = window.open('', '_blank');
    printWindow.document.open();
    printWindow.document.write('<html><head><title>Print</title></head><body>');
    printWindow.document.write(printContent);
    printWindow.document.close();

    printWindow.addEventListener('afterprint', function() {
        printWindow.close();
    });

    printWindow.print();
    var popu = document.getElementById('updatePopup');
    popu.style.display = 'none';
}


// OUTSIDE REPORT
    function report_out(ageValue) {
let formattedAgeString;

    // Check if the passed value is the calculated age object or the fallback string
    if (typeof ageValue === 'object' && ageValue !== null && ageValue.hasOwnProperty('years')) {
        // It's the age object, format it properly
        formattedAgeString = `${ageValue.years}y ${ageValue.months}m`;
    } else if (ageValue) {
        // It's the fallbackAge string
        formattedAgeString = `${ageValue}y`;
    } else {
        // It's null or empty
        formattedAgeString = '-';
    }
    var tableOutData = [];


    $('#table2 tbody tr').each(function(index, row) {
            var drugName = $(row).find('td:eq(0)').text().trim();
            var dose = $(row).find('td:eq(1) input').val();
            if (!dose) {
                dose = $(row).find('td:eq(1)').text().trim();
            }
            var period = $(row).find('td:eq(2) select').val();
            if (!period) {
                period = $(row).find('td:eq(2)').text().trim();
}
var terms = $(row).find('td:eq(3) input').val();
if (!terms) {
    terms = $(row).find('td:eq(3)').text().trim();
}


            dose = dose ? dose.trim() : '';
            period = period ? period.trim() : '';
            terms = terms ? terms.trim() : '';

            var rowData = {
                'drugName': drugName,
                'dose': dose,
                'period': period,
                'terms': terms

            };

            tableOutData.push(rowData);
        });


// Check if tableData is empty
if (tableOutData.length === 0) {
    silverBox({
        alertIcon: "error",
        text: "OUTSIDE Drug is empty",
        centerContent: true,
        cancelButton: {
            text: "OK"
        },
        theme: 'dark'
    });
}else{
    

// Generate printable content
var printContent = '';
printContent += `
                <p style="text-align: center;font-size: 12px;"><b>SUWA SEWANA MEDICAL CENTER</b><br>
                No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
                Hotline:- 045 22 75 111/ 070 62 22 300<br>
                Email:- suwasewanatreat@gmail.com<br>
                ---------------------------------------------------<br>
    `;
                @foreach ($patientDtl as $p)

 printContent += `
 <p style=" font-size: 11px;">Name of Patient:{{$p->name}}</p>
  <p style=" font-size: 11px;">Date : {{ date('Y-m-d') }}</p>
  <p style=" font-size: 11px;">Age : ${formattedAgeString}</p>

  <p style="text-align: center; font-size: 12px;"><b>DRUG REPORT</b></p>
                
                `;
                @endforeach
printContent += '<table style="width: 100%; border-collapse: collapse; font-size: 12px;"><thead><tr>';
printContent += '<th style="border: none;">Drug Name</th>';
printContent += '<th style="border: none;">Dose</th>';
printContent += '<th style="border: none;">Period</th>';
printContent += '<th style="border: none;">Terms</th>';
printContent += '</tr></thead><tbody>';

tableOutData.forEach(function(row) {
    printContent += '<tr>';
    printContent += '<td style="border: none;">' + row.drugName + '</td>';
    printContent += '<td style="border: none;">' + row.dose + '</td>';
    printContent += '<td style="border: none;">' + row.period + '</td>';
    printContent += '<td style="border: none;">' + row.terms + '</td>';
    printContent += '</tr>';
});

printContent += '</tbody></table>';
      printContent += `
                <p style="text-align: center;font-size: 12px;">---------------------------------------------------</p>
                <p style="text-align: center;font-size: 12px;">© Copyright Medlink. All Rights Reserved</p>`;

var printWindow = window.open('', '_blank');
printWindow.document.open();
printWindow.document.write('<html><head><title>Print</title></head><body>');
printWindow.document.write(printContent);
printWindow.document.write('</body></html>');
printWindow.document.close();

printWindow.addEventListener('afterprint', function() {
    printWindow.close();
});

printWindow.print();
        var popu = document.getElementById('updatePopup');
            popu.style.display = 'none';
}
}


// OPD REPORT

function report_opd(ageValue) {
    var tableData = [];
    console.log(age)
  let formattedAgeString;

    // Check if the passed value is the calculated age object or the fallback string
    if (typeof ageValue === 'object' && ageValue !== null && ageValue.hasOwnProperty('years')) {
        // It's the age object, format it properly
        formattedAgeString = `${ageValue.years}y ${ageValue.months}m`;
    } else if (ageValue) {
        // It's the fallbackAge string
        formattedAgeString = `${ageValue}y`;
    } else {
        // It's null or empty
        formattedAgeString = '-';
    }
    $('#faqs tbody tr').each(function(index, row) {
        var drugName = $(row).find('td:eq(0)').text().trim();
        var dose = $(row).find('td:eq(1) input').val();
        if (!dose) {
            dose = $(row).find('td:eq(1)').text().trim();
        }
        var period = $(row).find('td:eq(2) select').val();
        if (!period) {
            period = $(row).find('td:eq(2)').text().trim();
        }
        var terms = $(row).find('td:eq(3) input').val();
        if (!terms) {
            terms = $(row).find('td:eq(3)').text().trim();
        }
        dose = dose ? dose.trim() : '';
        period = period ? period.trim() : '';
        terms = terms ? terms.trim() : '';

        var rowData = {
            'drugName': drugName,
            'dose': dose,
            'period': period,
            'terms': terms
        };

        tableData.push(rowData);
    });

    if (tableData.length === 0) {
        silverBox({
            alertIcon: "error",
            text: "OPD Drug is empty",
            centerContent: true,
            cancelButton: {
                text: "OK"
            },
            theme: 'dark'
        });
        return false;
    } else {
        // Generate printable content
        var printContent = '';
        printContent += `
            <p style="text-align: center; font-size: 12px;"><b>SUWA SEWANA MEDICAL CENTER</b><br>
            No:78, Badulla Road, Lellopitiya, Rathnapura.<br>
            Hotline:- 045 22 75 111/ 070 62 22 300<br>
            Email:- suwasewanatreat@gmail.com<br>
            ---------------------------------------------------<br>
          </p>`;
        
@foreach ($patientDtl as $p)

 printContent += `
 <p style=" font-size: 11px;">Name of Patient:{{$p->name}}</p>
  <p style=" font-size: 11px;">Date : {{ date('Y-m-d') }}</p>
  <p style=" font-size: 11px;">Age : ${formattedAgeString}</p>

  <p style="text-align: center; font-size: 12px;"><b>OPD DRUG REPORT</b></p>
                
                `;
                @endforeach

        printContent += `
            <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
                <thead>
                    <tr>
                        <th style="border: none;">Drug Name</th>
                        <th style="border: none;">Dose</th>
                        <th style="border: none;">Period</th>
                        <th style="border: none;">Terms</th>
                    </tr>
                </thead>
                <tbody>`;

        tableData.forEach(function(row) {
            printContent += `
                <tr>
                    <td style="border: none;">${row.drugName}</td>
                    <td style="border: none;">${row.dose}</td>
                    <td style="border: none;">${row.period}</td>
                    <td style="border: none;">${row.terms}</td>
                </tr>`;
        });

        printContent += `
                </tbody>
            </table>
            <p style="text-align: center; font-size: 12px;">---------------------------------------------------</p>
            <table class="px-3" style="font-size: 12px;">
                <tr>
                    <td style="width: 100%; text-align: left;"><span>Drugs Charges:- Rs.</span> ${document.getElementById('amount').value}</td>
                </tr>
                <tr>
                    <td style="width: 100%; text-align: left;"><span>Channeling Charge:- Rs.</span> ${document.getElementById('Doctoramount').value}</td>
                </tr>
                <tr>
                    <td style="width: 100%; text-align: left;"><span>Total Amount:- Rs.</span> </td>
                </tr>
            </table>
            <p style="text-align: center; font-size: 12px;">© Copyright Medlink. All Rights Reserved</p>`;

       var printWindow = window.open('', '_blank');
printWindow.document.open();
printWindow.document.write('<html><head><title>Print</title></head><body>');
printWindow.document.write(printContent);
printWindow.document.write('</body></html>');
printWindow.document.close();

printWindow.addEventListener('afterprint', function() {
    printWindow.close();
});

printWindow.print();
        var popu = document.getElementById('updatePopup');
            popu.style.display = 'none';
}
}

</script>

<script>
function option(id) {
            silverBox({
                text: "Choose an option:",
                duration:0,
                       showCloseButton: true,
                cancelButton: 
            {
                text: "Option 2",
                duration:0,
                closeOnClick: false,
                onClick: function () {
                    var address1 = document.getElementById('add1').value;
                    var address2 = document.getElementById('add2').value;
                    var address3 = document.getElementById('add3').value;
                    var treatmentrep = document.getElementById('treatmentrep').value;
                    var amountrep = document.getElementById('amountrep').value;
                    var date1 = document.getElementById('date1').value;
                    var date2 = document.getElementById('date2').value;

                    if (address1 === "" || address2 === "" || address3 === "" || treatmentrep === "" || amountrep === "" || date1 === "" || date2 === "") {
                        alert("Please enter all values");
                        window.location.href = "/view_patient_details/"+id;
                    } else{
                        window.location.href = "/medical_certificate/" + id + "/" + address1 + "/" + address2 + "/" + address3 + "/"+ treatmentrep + "/" + amountrep + "/" + date1 + "/" + date2;

                    }
                },
            },
            customButton:
            {
                text: "Option 1",
                closeOnClick: false,
                showButton: true,
                onClick: function () {
                    var address1 = document.getElementById('add1').value;
                    var address2 = document.getElementById('add2').value;
                    var address3 = document.getElementById('add3').value;
                    var treatmentrep = document.getElementById('treatmentrep').value;
                    var amountrep = document.getElementById('amountrep').value;
                    var date1 = document.getElementById('date1').value;
                    var date2 = document.getElementById('date2').value;                    
                    if (address1 === "" || address2 === "" || address3 === "" || treatmentrep === "" || amountrep === "" || date1 === "" || date2 === "") {
                        alert("Please enter all values");
                        window.location.href = "/view_patient_details/"+id;
                    } else{
                    window.location.href = "/medical_certificate2/" + id + "/" + address1 + "/" + address2 + "/" + address3 + "/"+ treatmentrep + "/" + amountrep + "/" + date1 + "/" + date2;
                    }
                },
            },
        
       theme: "dark",
       input: [
              {
                     label: "Address Line 1",
                     type: "text",
                     placeHolder: "Enter Address Line 1",
                     name:"add1",
                     id:"add1",
                     className:"add1",
              },
              {
                     label: "Address Line 2",
                     type: "text",
                     placeHolder: "Enter Address Line 2",
                     name:"add2",
                     name:"add2",
                     id:"add2",
                     className:"add2"
              },
              {
                     label: "Address Line 3",
                     type: "text",
                     placeHolder: "Enter Address Line 3",
                     name:"add3",
                     id:"add3",

              },
              {
                     label: "Treatment",
                     type: "text",
                     placeHolder: "Enter Treatment",
                     name:"treatmentrep",
                     id:"treatmentrep"
              },
              {
                     label: "Amount",
                     type: "text",
                     placeHolder: "Enter Amount",
                     name:"amountrep",
                     id:"amountrep"
              },
              {
                     label: "Date 1",
                     type: "date",
                     placeHolder: "Enter Date 1",
                     id:"date1",
                     name:"date1"
              },
              {
                     label: "Date 2",
                     type: "date",
                     placeHolder: "Enter Date 2",
                     name:"date2",
                     id:"date2"

              }
       ]
            });
        }
function submitForm(formId, event) {
    // ✅ Grab table rows from the DOM
    const tableMedicalRows = $('#investigationTable tbody tr');
    const tableOPDRows = $('#faqs tbody tr');
    const tableOutRows = $('#table2 tbody tr');

 // ✅ 1. Corrected Check: Only fail if there are ZERO rows.
    if (tableMedicalRows.length === 0) {
        alert("Presenting Complaint is Empty");
        return; // Stop the submission
    }


    // ✅ 2. Check if OPD Drug table is empty
    if (tableOPDRows.length <= 0) {
        alert("OPD Drug is Empty");
        return;
    }

    // ✅ 3. Check if all dose and period fields are filled
    let allOPDDoseFilled = true;
    let allOPDPeriodFilled = true;
    let allOutDoseFilled = true;
    let allOutPeriodFilled = true;
    tableOPDRows.each(function () {
        const doseInput = $(this).find('input[name="opddose[]"]');
        const periodInput = $(this).find('input[name="opdperiod[]"]');

        if (doseInput.length === 0 || doseInput.val().trim() === '') {
            allOPDDoseFilled = false;
        }

        if (periodInput.length === 0 || periodInput.val().trim() === '') {
            allOPDPeriodFilled = false;
        }
    });
   tableOutRows.each(function () {
        const outdoseInput = $(this).find('input[name="outsidedose[]"]');
        const outperiodInput = $(this).find('input[name="outsideperiod[]"]');

        if (outdoseInput.length === 0 || outdoseInput.val().trim() === '') {
            allOutDoseFilled = false;
        }

        if (outperiodInput.length === 0 || outperiodInput.val().trim() === '') {
            allOutPeriodFilled = false;
        }
    });
    if (!allOPDDoseFilled) {
        alert("One or more OPD drug dose fields are empty.");
        return;
    }

    if (!allOPDPeriodFilled) {
        alert("One or more OPD drug period fields are empty.");
        return;
    }
    if (!allOutDoseFilled) {
        alert("One or more drug dose fields are empty.");
        return;
    }

    if (!allOutPeriodFilled) {
        alert("One or more drug period fields are empty.");
        return;
    }

    // ✅ 4. Final Confirmation
    const userConfirmed = window.confirm("Are you sure you want to proceed?");
    if (userConfirmed) {
        document.getElementById(formId).submit();
    } else {
        event.preventDefault();
    }
}



document.getElementById('form1').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault();
    }
});


    function investihandleKeyPress(event) {
        
        if (event.key === 'Enter') {
            addtableInvesti();
        }
    }
        function meditesthandleKeyPress(event) {
        
        if (event.key === 'Enter') {
            addtableMedicaltest();
        }
    }
    function opdhandleKeyPress(event) {
        
        if (event.key === 'Enter') {
            addtableopd();
        }
    }
    function outhandleKeyPress(event) {
        
        if (event.key === 'Enter') {
            addtableout();
        }
    }


    function validateForm() {
        var selectedValue = document.getElementById("name").value;
        if (selectedValue === "") {
            silverBox({
                alertIcon: "error",
                text: "Please select a value",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
            return false;
        }
        return true;
    }
</script>
<script>
    $(function() {
        $("#next_visit_date").datepicker({
            format: 'yy-mm-dd'
        });
    });
</script>

<script>
    // This Function use to print report function add insert data to PostdataForm and pass that data to dom pdf page
    function postData() {
        var tableData = [];
        var tableOutData = [];
        var tableMedical = [];
        var tableInvesti = [];


        $('#faqs tbody tr').each(function(index, row) {
            var drugName = $(row).find('td:eq(0)').text().trim();
            var dose = $(row).find('td:eq(1) input').val();
            if (!dose) {
    dose = $(row).find('td:eq(1)').text().trim();
}
var period = $(row).find('td:eq(2) select').val();
            if (!period) {
                period = $(row).find('td:eq(2)').text().trim();
}
var terms = $(row).find('td:eq(3) input').val();
if (!terms) {
    terms = $(row).find('td:eq(3)').text().trim();
}
            dose = dose ? dose.trim() : '';
            period = period ? period.trim() : '';
            terms = terms ? terms.trim() : '';

            var rowData = {
                'drugName': drugName,
                'dose': dose,
                'period': period,
                'terms': terms

            };



            tableData.push(rowData);
        });
        $('#table2 tbody tr').each(function(index, row) {
            var drugName = $(row).find('td:eq(0)').text().trim();
            var dose = $(row).find('td:eq(1) input').val();
            if (!dose) {
                dose = $(row).find('td:eq(1)').text().trim();
}
            var period = $(row).find('td:eq(2) select').val();
            if (!period) {
                period = $(row).find('td:eq(2)').text().trim();
}
var terms = $(row).find('td:eq(3) input').val();
if (!terms) {
                terms = $(row).find('td:eq(3)').text().trim();
}

            dose = dose ? dose.trim() : '';
            period = period ? period.trim() : '';
                        terms = terms ? terms.trim() : '';

            var rowData = {
                'drugName': drugName,
                'dose': dose,
                'period': period,
                'terms': terms
            };

            tableOutData.push(rowData);
        });

        $('#listView tbody tr').each(function(index, row) {
            var medicalTest = $(row).find('td:eq(0)').text().trim();

            var rowData = {
                'medicalTest': medicalTest,
            };

            tableMedical.push(rowData);
        });
        $('#investigationTable tbody tr').each(function(index, row) {
            var investigation = $(row).find('td:eq(0)').text().trim();

            var rowData = {
                'investigation': investigation,
            };

            tableInvesti.push(rowData);
        });

        var form = document.getElementById('postDataForm');
        form.elements['uid'].value = document.getElementById('user_id').value;
        form.elements['comment'].value = document.getElementById('comment').value;
        form.elements['treatment'].value = document.getElementById('treatment').value;
        form.elements['investigation'].value = document.getElementById('investigation_details').value;


        form.elements['tableData'].value = JSON.stringify(tableData);
        form.elements['tableOutData'].value = JSON.stringify(tableOutData);
        form.elements['tableMedical'].value = JSON.stringify(tableMedical);
        form.elements['tableInvesti'].value = JSON.stringify(tableInvesti);


        form.submit();
    }


    }

</script>

<script>
    // this script tag use to open popup box and close popup box 
    // assign to old user
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('openPopup').addEventListener('click', function() {
            document.getElementById('updatePopup').style.display = 'block';
        });
        document.getElementById('closePopup').addEventListener('click', function() {
            document.getElementById('updatePopup').style.display = 'none';
        });
    });
</script>
<!-- outside table -->
<script>
   function addtableout() {
        var drugName = $('#outInput').val().trim();
        if (drugName === "") {
            silverBox({
                alertIcon: "error",
                text: "Drug name is empty",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        } else if (!isOutsideDuplicate(drugName)) {
            addoutside(drugName);
            $('#outInput').val('');
            var datalistOptions = $('#drugList option');
    var isInDatalist = false;

            datalistOptions.each(function() {
                if ($(this).val() === drugName) {
                    isInDatalist = true;
                    return false; // Exit the loop early since we found a match
                }
            });
            if (!isInDatalist) {
                // If the value is not in the datalist, proceed to add it
                $.ajax({
                    type: 'POST',
                    url: '/addDrugnot',
                    data: { drug_name: drugName },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            console.log('Drug test added to the database');
                        } else {
                            console.error('Failed to add Drug test to the database');
                        }
                    },
                    error: function(error) {
                        console.error('Error medi:', error);
                    }
                });
            } else {
                console.error('Drug test already exists in the datalist');
            }
        }  else {
            silverBox({
                alertIcon: "error",
                text: "Drug name already exists",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        }
        // Get the input element
        $('input[name="outsidedose[]"]').last().focus();

    }

    function isOutsideDuplicate(name) {
        return $('#table2 tbody td:contains("' + name + '")').length > 0;
    }

    function addoutside(drugName) {
        var table = $('#table2 tbody');
        var previousRow = table.find('tr:last');
    if (previousRow && previousRow.length > 0) {
    var previousDoseInput = previousRow.find('input[name="outsidedose[]"]');
    var previousPeriodInput = previousRow.find('input[name="outsideperiod[]"]');

    if (previousDoseInput.length > 0 && previousPeriodInput.length > 0) {
        var previousDose = previousDoseInput.val().trim();
        var previousPeriod = previousPeriodInput.val().trim();

        if (previousDose === '' || previousPeriod === '') {
            silverBox({
                alertIcon: "error",
                text: "Previous drug's dose and period cannot be empty.",
                centerContent: true,
                cancelButton: {
                    text: "OK",
                    onClick: function () {
                        previousDoseInput.focus();
                    }
                },
                theme: 'dark'
            });
            return; // Prevent adding a new drug
        }
    }
}
var newRow =
    '<tr>' +
    '<td style="text-align: left; line-height: 1.3;"><input type="hidden" style="font-size:10px;" name="outsideid[]" class="form-control" value="' +
    drugName + '">' + drugName + '</td>' +
    '<td><input type="text" style="font-size:10px;width: 50px;" name="outsidedose[]" class="form-control" list="dose" ></td>' +
    '<td><select name="outterms[]"   required>';
    
@foreach ($terms as $term)
    newRow += '<option value="{{ $term->terms }}">{{ $term->terms }}</option>';
@endforeach
newRow += '<td><input type="text" style="font-size:10px;" name="outsideperiod[]" class="form-control"></td>' +
    '<td><button type="button" onclick="deleteRow(this)" style="font-size:10px;" class="btn-sm btn-danger delete-row">Delete</button></td>' +
    '</tr>';

table.append(newRow);

        // Attach an event listener to the last dose input field
    table.find('input[name="outsidedose[]"]').last().on('keydown', function (e) {
       var previousRow = table.find('tr:last');

            var previousDose = previousRow.find('input[name="outsidedose[]"]').val().trim();
    var $currentInput = $(this); // Reference to the current input field

            if (e.key === 'Enter') {
                if(previousDose === ''){
                    silverBox({
                        alertIcon: "error",
                        text: "Previous drug\'s dose  cannot be empty.",
                        centerContent: true,
                        cancelButton: {
                                text: "OK",
                                onClick: function () {
                    $('input[name="outsidedose[]"]').last().focus();

                                }
                        }
                    })
                    table.find('input[name="outsidedose[]"]').last().focus();
                }else{
                    event.preventDefault();

                    // Focus on the next period input field
                    $('select[name="outterms[]"]').last().focus();
                }
            }else if (e.key === 'Escape') {
                event.preventDefault();
                var previousRow = table.find('tr:last');
                previousRow.remove();
            } 
            else if (e.ctrlKey && e.key === 'm') {
        e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");

    } 
    });

// Attach an event listener to the last input field
table.find('input[name="outsideperiod[]"]').last().on('keydown', function (e) {
    var $currentInput = $(this); // Reference to the current input field
    
    if (e.key === 'Enter') {
        event.preventDefault();
        
        // Focus on the specified input field
        var dataInput = document.getElementById('outInput');
        dataInput.focus();
    } else if (e.ctrlKey && e.key === 'm') {
        e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");

    } else if (e.key === 'Escape') {
        event.preventDefault();
        
        // Remove the current row
        var previousRow = $currentInput.closest('tr');
        previousRow.remove();
    } 
});

// Dose
table.find('input[name="outsidedose[]"]').last().on('keydown', function (e) {
    var $currentInput = $(this); // Reference to the current input field
 if (e.ctrlKey && e.key === '1') {
        e.preventDefault();
        var currentValue = "1/2";
        $currentInput.val(currentValue);

    } else if (e.key === 'Escape') {
        event.preventDefault();
        
        // Remove the current row
        var previousRow = $currentInput.closest('tr');
        previousRow.remove();
    }  else if (e.ctrlKey && e.key === '2') {
        e.preventDefault();
        var currentValue = "1/4";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '3') {
        e.preventDefault();
        var currentValue = "3/4";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '4') {
        e.preventDefault();
        var currentValue = "2/3";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '5') {
        e.preventDefault();
        var currentValue = "1/3";
        $currentInput.val(currentValue);

    }  else if (e.ctrlKey && e.key === '6') {
      e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");

    } 
});
// Attach an event listener to the terms dropdowns
table.find('select[name="outterms[]"]').on('change keydown', function (e) {
    var $currentSelect = $(this); // Reference to the current select element
    
    if (e.type === 'keydown') {
        if (e.key >= '0' && e.key <= '9') {
            e.stopPropagation(); // Stop the event from propagating to other rows
            var index = parseInt(e.key);

            // Adjust index for zero-based index
            if (index === 0) {
                index = 9;
            } else {
                index--;
            }

            // Set the selected index for the current select element only
            $currentSelect.prop('selectedIndex', index);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            
            // Focus on the next input field (outsideperiod) in the current row
            $currentSelect.closest('tr').find('input[name="outsideperiod[]"]').focus();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            
            // Remove the current row
            $currentSelect.closest('tr').remove();
        }
    } else if (e.type === 'change') {
        // Handle change event if needed
    }
});

    }

    function deleteRow(button) {
        var row = $(button).closest('tr');
        row.remove();
    }
</script>



<!-- opdside table -->
<script>
    function addtableopd() {
        var drugName = $('#opdInput').val().trim();
        if (drugName === "") {
            silverBox({
                alertIcon: "error",
                text: "Drug name is empty",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        } else if (!isOpdDuplicate(drugName)) {
            addopd(drugName);
            $('#opdInput').val('');
            var datalistOptions = $('#drugList option');
    var isInDatalist = false;

            datalistOptions.each(function() {
                if ($(this).val() === drugName) {
                    isInDatalist = true;
                    return false; // Exit the loop early since we found a match
                }
            });
            if (!isInDatalist) {
                // If the value is not in the datalist, proceed to add it
                $.ajax({
                    type: 'POST',
                    url: '/addDrugnot',
                    data: { drug_name: drugName },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            console.log('Drug test added to the database');
                        } else {
                            console.error('Failed to add Drug test to the database');
                        }
                    },
                    error: function(error) {
                        console.error('Error medi:', error);
                    }
                });
            } else {
                console.error('Drug test already exists in the datalist');
            }}
            else {
            silverBox({
                alertIcon: "error",
                text: "Drug name already exists",
                centerContent: true,
                theme:'dark',
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        }
        $('input[name="opddose[]"]').last().focus();

    }

    function isOpdDuplicate(name) {
        return $('#faqs tbody td:contains("' + name + '")').length > 0;
    }

    function addopd(drugName) {
        var table = $('#faqs tbody');
        var previousRow = table.find('tr:last');
if (previousRow && previousRow.length > 0) {
    var previousDoseInput = previousRow.find('input[name="opddose[]"]');
    var previousPeriodInput = previousRow.find('input[name="opdperiod[]"]');

    if (previousDoseInput.length > 0 && previousPeriodInput.length > 0) {
        var previousDose = previousDoseInput.val().trim();
        var previousPeriod = previousPeriodInput.val().trim();

        if (previousDose === '' || previousPeriod === '') {
            silverBox({
                alertIcon: "error",
                text: "Previous drug's dose and period cannot be empty.",
                centerContent: true,
                cancelButton: {
                    text: "OK",
                    onClick: function () {
                        previousDoseInput.focus();
                    }
                },
                theme: 'dark'
            });
            return; // Prevent adding a new drug
        }
    }
}

        var newRow = '<tr>' +
            '<td style="text-align: left; line-height: 1.3;" ><input type="hidden" style="font-size:10px;" name="opdid[]" class="form-control" value="' +
            drugName + '">' + drugName + '</td>' +
            '<td><input type="text" style="font-size:10px;width: 50px;" name="opddose[]" class="form-control" list="dose" required ></td>' +
            '<td><select name="termsOPD[]"   required>';
            @foreach ($terms as $term)
    newRow += '<option value="{{ $term->terms }}">{{ $term->terms }}</option>';
@endforeach
newRow += '<td><input type="text" style="font-size:10px;" name="opdperiod[]" class="form-control"></td>' +
            '<td><button type="button" onclick="deleteRow(this)" style="font-size:10px;" class="btn-sm btn-danger delete-row">Delete</button></td>' +
            '</tr>';
        table.append(newRow);
// Attach an event listener to the last input field
table.find('input[name="opddose[]"]').last().on('keydown', function (e) {
    var previousRow = table.find('tr:last');
    var previousDose = previousRow.find('input[name="opddose[]"]').val().trim();
    var $currentInput = $(this); // Reference to the current input field

    if (e.key === 'Enter') {
        if(previousDose === ''){
            silverBox({
                alertIcon: "error",
                text: "Previous drug\'s dose  cannot be empty.",
                centerContent: true,
                theme:'dark',
                cancelButton: {
                    text: "OK",
                    onClick: function () {
                        $('input[name="opddose[]"]').last().focus();
                    }
                }
            });
            table.find('input[name="opddose[]"]').last().focus();
        } else {
            e.preventDefault();
            table.find('select[name="termsOPD[]"]').last().focus();
        }
    } else if (e.key === 'Escape') {
        e.preventDefault();
        previousRow.remove();
    }
});

// Event listener for Ctrl + M to add "ml" unit
table.find('input[name="opddose[]"]').last().on('keydown', function (e) {
    var $currentInput = $(this); // Reference to the current input field
    
    if (e.ctrlKey && e.key === 'm') {
        e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");
    }
});
// Dose
table.find('input[name="opddose[]"]').last().on('keydown', function (e) {
    var $currentInput = $(this); // Reference to the current input field
 if (e.ctrlKey && e.key === '1') {
        e.preventDefault();
        var currentValue = "1/2";
        $currentInput.val(currentValue);

    } else if (e.key === 'Escape') {
        event.preventDefault();
        
        // Remove the current row
        var previousRow = $currentInput.closest('tr');
        previousRow.remove();
    }  else if (e.ctrlKey && e.key === '2') {
        e.preventDefault();
        var currentValue = "1/4";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '3') {
        e.preventDefault();
        var currentValue = "3/4";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '4') {
        e.preventDefault();
        var currentValue = "2/3";
        $currentInput.val(currentValue);

    } else if (e.ctrlKey && e.key === '5') {
        e.preventDefault();
        var currentValue = "1/3";
        $currentInput.val(currentValue);

    }  else if (e.ctrlKey && e.key === '6') {
      e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");

    } 
});
// Attach an event listener to the last input field
table.find('input[name="opdperiod[]"]').last().on('keydown', function (e) {
    var $currentInput = $(this); // Reference to the current input field

    if (e.key === 'Enter') {
        e.preventDefault(); // Use e.preventDefault() instead of event.preventDefault()
        
        // Focus on the specified input field
        var dataInput = document.getElementById('opdInput');
        dataInput.focus();
    } else if (e.key === 'Escape') {
        e.preventDefault();
        
        // Remove the current row
        var previousRow = table.find('tr:last');
        previousRow.remove();
    } else if (e.ctrlKey && e.key === 'm') {
        e.preventDefault();
        
        // Add "ml" unit to the current input field value
        var currentValue = $currentInput.val();
        $currentInput.val(currentValue + "ml");
    }
});

    table.find('select[name="termsOPD[]"]').on('change keydown', function (e) {
    var $currentSelect = $(this); // Reference to the current select element
    
    if (e.type === 'keydown') {
        if (e.key >= '0' && e.key <= '9') {
            e.stopPropagation(); // Stop the event from propagating to other rows
            var index = parseInt(e.key);

            // Adjust index for zero-based index
            if (index === 0) {
                index = 9;
            } else {
                index--;
            }

            // Set the selected index for the current select element only
            $currentSelect.prop('selectedIndex', index);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            
            // Focus on the next input field (outsideperiod) in the current row
            $currentSelect.closest('tr').find('input[name="opdperiod[]"]').focus();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            
            // Remove the current row
            $currentSelect.closest('tr').remove();
        }
    } else if (e.type === 'change') {
        // Handle change event if needed
    }
});

    }

    function deleteRow(button) {
        var row = $(button).closest('tr');
        row.remove();
    }
</script>
<script>
// escape button delete table last row
    document.addEventListener('DOMContentLoaded', function() {
        $('#opdInput').on('keydown', function (e) {

if (e.key === 'Escape') {
    e.preventDefault();
    var table = $('#faqs tbody');
    var previousRow = table.find('tr:last');
    previousRow.remove();
}
});
    });
</script>
<script>
// escape button delete table last row
    document.addEventListener('DOMContentLoaded', function() {
        $('#outInput').on('keydown', function (e) {

if (e.key === 'Escape') {
    e.preventDefault();
    var table = $('#table2 tbody');
    var previousRow = table.find('tr:last');
    previousRow.remove();
}
});
    });
</script>
<!-- MedicalTest table -->
<script>
var medicalTestsArray = [];

function addtableMedicaltest() {
    var mediTestInput = $('#mediTest');
    var mediTestValue = mediTestInput.val().trim();

    if (mediTestValue === "") {
        silverBox({
                alertIcon: "error",
                text: "Medical test name is empty",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
    } else if (!medicalTestsArray.includes(mediTestValue)) {

        addMedicaltable(mediTestValue);
        medicalTestsArray.push(mediTestValue);
        mediTestInput.val('');
    // Check if the value is present in the datalist
    var datalistOptions = $('#mediList option');
    var isInDatalist = false;

    datalistOptions.each(function() {
        if ($(this).val() === mediTestValue) {
            isInDatalist = true;
            return false; // Exit the loop early since we found a match
        }
    });

    if (!isInDatalist) {
        // If the value is not in the datalist, proceed to add it
        $.ajax({
            type: 'POST',
            url: '/addMedicalTestnot',
            data: { medical_test_name: mediTestValue },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    console.log('Medical test added to the database');
                } else {
                    console.error('Failed to add medical test to the database');
                }
            },
            error: function(error) {
                console.error('Error medi:', error);
            }
        });
    } else {
        // Handle the case where the value is already in the datalist
        console.error('Medical test already exists in the datalist');
    }

} else {
        silverBox({
                alertIcon: "error",
                text: "Medical test name already exists",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
    }
    var dataInput = document.getElementById('mediTest');

                // Focus on the input field
                dataInput.focus();
}

function addMedicaltable(drugName) {
        var table = $('#listView');
        var newItem = '<tr>' +
            '<input type="hidden" style="font-size:10px;" name="medid[]" class="form-control" value="' +
            drugName + '"> ' + drugName +

            '<td style="text-align: left; line-height: 1.3;">' + drugName + '</td>' +
            '<td><button type="button" style="font-size:8px;" class="btn-sm btn-danger delete-item">Delete</button></td>' +
            '</tr>';
        table.append(newItem);
    }


function deleteItem(button) {
    var row = $(button).closest('tr');
    var medicalTestName = row.find('td:first').text();
    medicalTestsArray = medicalTestsArray.filter(item => item !== medicalTestName);
    row.remove();
}
</script>
<script>
// escape button delete table last row
    document.addEventListener('DOMContentLoaded', function() {
        $('#mediTest').on('keydown', function (e) {

if (e.key === 'Escape') {
    e.preventDefault();
    var table = $('#listView tbody');
    var previousRow = table.find('tr:last');
    previousRow.remove();
}
});
    });
</script>
<!-- Investigation table -->
<script>
function addtableInvesti() {
        var data = $('#investi').val().trim();
        if (data === "") {
            silverBox({
                alertIcon: "error",
                text: "Investigation name is empty",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        } else if (!isInvestigationDuplicate(data)) {
            var datalistOptions = $('#invList option');
            var isInDatalist = false;
            addInvestitable(data);
            $('#investi').val('');
            datalistOptions.each(function() {
                if ($(this).val() === data) {
                    isInDatalist = true;
                    return false; // Exit the loop early since we found a match
                }
            });
            if (!isInDatalist) {
                // If the value is not in the datalist, proceed to add it
                $.ajax({
                    type: 'POST',
                    url: '/addInvestiTestnot',
                    data: { category_name: data },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            console.log('Investigation test added to the database');
                        } else {
                            console.error('Failed to add Investigation test to the database');
                        }
                    },
                    error: function(error) {
                        console.error('Error medi:', error);
                    }
                });
            } else {
                console.error('Investigation test already exists in the datalist');
            }

        }  else {
            silverBox({
                alertIcon: "error",
                text: "Investigation name already exists",
                centerContent: true,
                cancelButton: {
                        text: "OK"
                },
                theme:'dark'
            })
        }
        var dataInput = document.getElementById('investi');

                // Focus on the input field
                dataInput.focus();
    }

    function isInvestigationDuplicate(name) {
        return $('#investigationTable tbody td:contains("' + name + '")').length > 0;
    }

function addInvestitable(drugName) {
        var table = $('#investigationTable');
        var newItem = '<tr>' +
            '<input type="hidden" style="font-size:10px;" name="invid[]" class="form-control" value="' +
            drugName + '"> ' + drugName +
            '<td style="text-align: left; line-height: 1.3;">' + drugName + '</td>' +
            '<td><button type="button" style="font-size:8px;" class="btn-sm btn-danger delete-item-investi">Delete</button></td>' +
            '</tr>';
        table.append(newItem);
    }


    function deleteInvestiItem(button) {
        var row = $(button).closest('tr');
        row.remove();
    }
</script>
<script>
// escape button delete table last row
    document.addEventListener('DOMContentLoaded', function() {
        $('#investi').on('keydown', function (e) {

if (e.key === 'Escape') {
    e.preventDefault();
    var table = $('#investigationTable tbody');
    var previousRow = table.find('tr:last');
    previousRow.remove();
}
});
    });
</script>
<!-- Delete row-->
<script>
    $(document).ready(function() {
        // opd drug table
        $('#faqs').on('click', '.delete-row', function() {
            $(this).closest('tr').remove();
        });

        // outside drug table
        $('#table2').on('click', '.delete-row', function() {
            $(this).closest('tr').remove();
        });

        // medicaltest drug table
        $('#listView').on('click', '.delete-item', function() {
            $(this).closest('tr').remove();
        });
        // Investigation drug table
        $('#investigationTable').on('click', '.delete-item-investi', function() {
            $(this).closest('tr').remove();
        });
    });
</script>
<script>
function validateNumericInput(inputElement) {
    // Allow only numeric values for dose and period
    inputElement.value = inputElement.value.replace(/[^0-9]/g, '');
}
</script>
<script>
    function adjustHeight(textarea) {
        textarea.style.height = "auto";
        textarea.style.height = (textarea.scrollHeight) + "px";
    }



</script>
</html>