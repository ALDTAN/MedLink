<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outside drugs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style type="text/css">
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
                font-size: 10px; /* Adjust the font size as needed */

            }
</style>
</head>
<body>
<p style="text-align: center;"><b>SUWA SEWANA MEDICAL CENTER</b><br>
No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
Hotline:- 045 22 75 111/ 070 62 22 300<br>
Email:-suwasewanatreat@gmail.com<br>
---------------------------------------------------<br>
<span><b>OUT SIDE DRUG REPORT</b></span></p>
@foreach ($patients as $p)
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
                        @endforeach
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Drug Name</th>
                <th>Dose</th>
                <th>Terms</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($outReport as $row)
                <tr>
                    <td>{{ $row['drugName'] }}</td>
                    <td>{{ $row['dose'] }}</td>
                    <td>{{ $row['period'] }}</td>
                     <td>{{ $row['terms'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table style="width: 100%;" class="px-3">
<tr>
<td style="width: 100%; text-align: right;">  </td>
</tr>
<tr>
<td style="width: 100%; text-align: right;">

<br>
<br>
..........................</td>
</tr>
<tr>
<td style="width: 100%; text-align: right;"> Doctor in Charge</td>
</tr>
    </table>
        <footer>
    <div class="copyright">
                &copy; Copyright <strong><span>Medlink</span></strong>. All Rights Reserved
            </div>
    </footer>
    <script>
    window.onload = function() {
        window.print();

        window.addEventListener('afterprint', function() {
            // Redirect after printing is done
            history.back();
        });
    };
</script>

<!-- Latest compiled and minified JavaScript -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>