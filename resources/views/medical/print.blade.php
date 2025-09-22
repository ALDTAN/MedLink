<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .clinic-header { text-align: center; font-size: 14px; font-weight: bold; }
        .signature-section { text-align: right; margin-top: 80px; }
    </style>
</head>
<body>
    <div class="clinic-header">
        SUWA SEWANA MEDICAL CENTER<br>
        NO:78, Badulla Road, Lellopitiya, Rathnapura<br>
        T.P.045 22 75 111 | Hotline: 070 62 22 300<br>
        Mail: suwasewanatreat@gmail.com
    </div>

    <br><br>

    <p>
        This is to certify that Mr/Mrs/Miss <b>{{ $name }}</b> of <b>{{ $address }}</b><br>
        was under my medical treatment for <b>{{ $treatment }}</b> from <b>{{ $date1 }}</b> to <b>{{ $date2 }}</b><br>
        and was charged <b>Rs. {{ $amount }}/=</b> for treatment, investigation, and consultation.
    </p>

    <div class="signature-section">
        <p>Thank You,</p>
        <br><br>
        <p>..........................</p>
        <p>Doctor in Charge</p>
    </div>
</body>
</html>
