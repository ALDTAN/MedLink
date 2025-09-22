<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OPD Drugs</title>

        <style type="text/css">
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
            }

    </style>
</head>
<body>
    <div id="content">

<p style="text-align: center;"><b>SUWA SEWANA MEDICAL CENTER</b>
No:78, Badulla Road,Lellopitiya,Rathnapura.<br>
Hotline:- 045 22 75 111/ 070 62 22 300<br>
Email:-suwasewanatreat@gmail.com<br>
---------------------------------------------------<br>
<span><b>OPD DRUG REPORT</b></span></p>
@foreach ($patients as $p)

                        <table style="text-align: left; border-collapse: collapse;">
                                    <thead>
                                        <tr>
                                    <th colspan="3">Name of Patient</th>
                                    <th colspan="1">: {{$p->name}}</th>
                                </tr>
            <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
        </thead>
                            <tbody>
                                <tr>
                                    <td >Age</td>
                                    <td id="age"></td>
                                    <td style="text-align: right;">Date</td>
                                    <td>: {{ date('Y-m-d') }}</td>
                                </tr>
                                    <tr>
                                        <td style="text-align: left;width: 15%;">P. No</td>
                                    <td style="text-align: left;width: 25%;">: {{$p->id}}</td>
                                    <td style="text-align: right; padding-left:3px;width: 25%;">Ap Num</td>
<td>: {{ $appoi->last()->appointment_no }}</td>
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

                        @endforeach
                        <p style="text-align: center;">---------------------------------------------------</p>

@if (empty($opdReport1))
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
            @foreach ($opdReport as $outdrugs)
                <tr>
                    <td>{{ $outdrugs->drug }}</td>
                    <td>{{ $outdrugs->dose }}</td>
                    <td>{{ $outdrugs->terms }}</td>
                    <td>{{ $outdrugs->period }}</td>
                </tr>
            @endforeach

            
        </tbody>
    </table>
@else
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
            @foreach ($opdReport1 as $row)
                <tr>
                    <td>{{ $row['drugName'] }}</td>
                    <td>{{ $row['dose'] }}</td>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['terms'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<p style="text-align: center;">---------------------------------------------------</p>
    <table class="px-3">

<tr>
<td style="width: 100%; text-align: left;"><span>Drugs Charges:- Rs.</span> </td>
</tr>
<tr>
<td style="width: 100%; text-align: left;"><span>Channeling Charge:- Rs.</span> {{ $Doctoramount }}</td>
</tr>
<tr>
<td style="width: 100%; text-align: left;"><span>Total Amount:- Rs.</span>       

 </td>

</tr>
    </table>
<p style="text-align: center;">© Copyright Medlink. All Rights Reserved</p>
</div>


<script>
    window.onload = function() {
        window.print();

        window.addEventListener('afterprint', function() {
    // Redirect after printing is done
    window.location.href = '/patient_list_view';
  });
    };
</script>
</body>
</html>