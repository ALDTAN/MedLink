<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageName }}</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>


        /* Custom styles go here */
        body {
            width: 80mm;
                margin: 0;
                padding: 0;
                font-size: 10px; /* Adjust the font size as needed */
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
<p style="text-align: center;"><b>SUWA SEWANA MEDICAL CENTER</b><br>
No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
Hotline:- 045 22 75 111/ 070 62 22 300<br>
Email:-suwasewanatreat@gmail.com<br>
---------------------------------------------------<br>
<span><b>{{ $pageName }}</b></span></p>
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
                                                                <table class="table table-striped patient-table">
                                    <thead>
                                    <th>Date</th>
                <th>Investigation Category</th>
                <th>Investigation Details</th>
                <th>Treatments</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($selectedValues as $value)
                                        <tr>
                                            <td> {{ $value['date'] }}</td>
                                            <td> {{ $value['categorie'] }}</td>
                                            <td> {{ $value['details'] }}</td>
                                            <td> {{ $value['treatment'] }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
<footer>
    <div class="copyright">
                &copy; Copyright <strong><span>Medlink</span></strong>. All Rights Reserved
            </div>
    </footer>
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