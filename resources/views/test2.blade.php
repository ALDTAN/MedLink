<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Today report</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Custom styles go here */
        body {
            width: 80mm;
            margin: 0;
            padding: 0;
            font-size: 10px; /* Adjust the font size as needed */
            align-items:center;
        }

        .report-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .patient-table {
            width: 100%;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="app">
        <div class="name text-center">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="report-header">
                    <p style="text-align: center;"><b>SUWA SEWANA MEDICAL CENTER</b>
No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
Hotline:- 045 22 75 111/ 070 62 22 300<br>
Email:-suwasewanatreat@gmail.com<br>
---------------------------------------------------<br>
<span><b>PATIENT REPORT</b></span></p>
@foreach ($patients as $p)
<table style="width:100%">
    <thead >
        <th style="width:50%"></th>
        <th style="width:50%"></th>
    </thead>
    <tbody>
        <tr>
            <td>
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td>Name</td>
                    <td>: {{$p->name}}</td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td id="age"></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td>: {{$p->gender}}</td>
                </tr>
                <tr>
                    <td>Date</td>
                    <td>: {{ date('Y-m-d') }}</td>
                </tr>
            </tbody>
        </table>
        <script>
function calculateAgeWithMonths(birthday) {
    if (!birthday || birthday === '-') {
        return { years: '-', months: '-' }; // Return default values
    }
    
    const birthDate = new Date(birthday);
    const currentDate = new Date();

    let ageYears = currentDate.getFullYear() - birthDate.getFullYear();

    if (currentDate.getMonth() < birthDate.getMonth() || (currentDate.getMonth() === birthDate.getMonth() && currentDate.getDate() < birthDate.getDate())) {
        ageYears--;
    }

    let ageMonths = currentDate.getMonth() - birthDate.getMonth();
    if (ageMonths < 0) {
        ageMonths += 12;
    }

    return { years: ageYears, months: ageMonths };
}

const birthday = '{{ $p->birthday }}'; 

const age = calculateAgeWithMonths(birthday);
document.getElementById("age").textContent = ": " + (age.years !== '-' ? age.years + "y " : '') + (age.months !== '-' ? age.months + "m" : '');
</script>
            </td>
            <td>
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td style="width:30%;">Doctor</td>
                    <td style="width:70%;">: Dr. {{ Auth::user()->name }}</td>
                </tr>
                <tr>
                    <td>Contact Number</td>
                    <td>: {{ Auth::user()->number }}</td>
                </tr>
                <tr>
                    <td>id</td>
                    <td>: {{ Auth::user()->mid }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: {{ Auth::user()->email }}</td>
                </tr>
            </tbody>
        </table>
            </td>
        </tr>
        
    </tbody>
</table>

                        
                        @endforeach
                        
                    </div>
                </div>
            </div>

           <!-- Treatment Details -->
<div class="row">
    <div class="col-md-12 text-center"> <!-- Apply text-center class here -->
        <p><b>Treatment Details</b></p>
        <p>{{ $treatment }}</p>
    </div>
</div>

<!-- Investigation Details -->
<div class="row">
    <div class="col-md-12 text-center"> <!-- Apply text-center class here -->
        <p><b>Investigation Details</b></p>
        <p>{{ $investigation }}</p>
    </div>
</div>

<!-- Comment History -->
<div class="row">
    <div class="col-md-12 text-center"> <!-- Apply text-center class here -->
        <p><b>Comment History</b></p>
        <p>{{ $comment }}</p>
    </div>
</div>

            <!-- OPD Drug details -->
<div class="row text-center"> <!-- Apply text-center class here -->
    <div class="col-md-12">
        <b>OPD Drug details</b>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Drug Name</th>
                    <th>Dose</th>
                    <th>Period</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tableData as $row)
                <tr>
                    <td>{{ $row['drugName'] }}</td>
                    <td>{{ $row['dose'] }}</td>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['terms'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Outside Drug details -->
<div class="row text-center"> <!-- Apply text-center class here -->
    <div class="col-md-12">
        <b>Outside Drug details</b>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Drug Name</th>
                    <th>Dose</th>
                    <th>Period</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tableoutData as $row)
                <tr>
                    <td>{{ $row['drugName'] }}</td>
                    <td>{{ $row['dose'] }}</td>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['terms'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Medical Test details -->
<div class="row text-center"> <!-- Apply text-center class here -->
    <div class="col-md-12">
        <b>Medical Test details</b>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Test Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tableMedical as $row)
                <tr>
                    <td>{{ $row['medicalTest'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Investigation Category -->
<div class="row text-center"> <!-- Apply text-center class here -->
    <div class="col-md-12">
        <b>Investigation Category</b>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tableInvesti as $row)
                <tr>
                    <td>{{ $row['investigation'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Signature of Doctor -->
<div class="row text-right"> <!-- Apply text-center class here -->
    <div class="col-md-12">
        <br>
        <br>
        <br>
        <br>
        <p>Signature Of Doctor</p>
        <p>Date: {{ now()->format('Y-m-d') }}</p>
    </div>
</div>

    </div>

    <!-- Bootstrap JS and dependencies (jQuery) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.debug.js"></script>
    <!-- html2canvas -->
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>
    window.onload = function() {
        window.print();

        window.addEventListener('afterprint', function() {
            // Redirect after printing is done
            history.back();
        });
    };
</script>

</body>

</html>
