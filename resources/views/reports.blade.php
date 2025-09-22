<!DOCTYPE html>
<html lang="en">

<head> @include('header') <title></title>

</head>

<body class="g-sidenav-show  bg-gray-100">
    @extends('layouts.app')
    @section('content')
    <div class="container">
        <div class="row mt-4">
            <a href="{{ route('home') }}"><button style="border-radius:5px;" type="button" class="btn  btn-info btn-sm"><b>Home</b></button></a>


            <div class="col-12">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                            type="button" role="tab" aria-controls="home" aria-selected="true">Daily Report
                            </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="false">Monthly Report
                            </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="annual-tab" data-bs-toggle="tab" data-bs-target="#annual"
                            type="button" role="tab" aria-controls="annual" aria-selected="false">Anual Report
                           </button>
                    </li>
                                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="inv-tab" data-bs-toggle="tab" data-bs-target="#inv"
                            type="button" role="tab" aria-controls="inv" aria-selected="false"> Investigation</button>
                    </li>
                </ul>


                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="d-flex flex-column flex-md-row py-2 align-items-center justify-content-between">
                            <div class="d-flex">
                                <input style="font-size: 12px;" type="text" class="form-control" id="daily"
                                    name="daily" placeholder="Search Name" value=""
                                    onkeyup="searchFunction1()">
                            </div>
                            <button class="btn btn-primary" onclick="printTable()" style="border-radius:5px;" >Print Table</button>

                            @error('medi_name_de')
                            <div role="alert" id="alert-dialog"
                                class="alert m-2 rounded alert-danger alert-dismissible fade show flex-end">
                                Name required<button id='close-alert' type="button" class="close"
                                    data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button></div>
                            @enderror
                        </div>


                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                            <table id="example1" class="table table-bordered" style="background-color: #e6eef4;">
                                <thead style="position: sticky; top: 0; z-index: 1;">
                                    <tr style="font-size: 14px; background-color: #B4CAEB;">
                                        <th scope="col" style="width: 60%;">Name</th>
                                        <th scope="col" style="width: 15%;">Phone Number</th>
                                        <th scope="col" style="width: 15%;">NIC Number</th>
                                        <th scope="col" style="width: 10%;">Doctor Channeling Amount</th>


                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($finishedList as $list)
                                    <tr>
                                        <td>{{ $list->patient->name }}</td>
                                        <td>{{ $list->patient->mobile }}</td>
                                        <td>{{ $list->patient->nic }}</td>
                                        <td>Rs.{{ $list->Doctoramount }}</td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>



                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="d-flex flex-column flex-md-row py-2 align-items-center justify-content-between">
                            <div class="d-flex">
                            <input style="font-size: 12px;" type="text" class="form-control" id="medi_name_de"
                                    name="medi_name_de" placeholder="Search Month" value=""
                                    onkeyup="searchFunction()">
                            </div>
                            <button class="btn btn-primary" onclick="printTable2()" style="border-radius:5px;" >Print Table</button>

                            @error('medi_name_de')
                            <div role="alert" id="alert-dialog"
                                class="alert m-2 rounded alert-danger alert-dismissible fade show flex-end">
                                Name required<button id='close-alert' type="button" class="close"
                                    data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button></div>
                            @enderror
                        </div>
                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                            <table id="example2" class="table table-bordered" style="background-color: #e6eef4;">
                                <thead style="position: sticky; top: 0; z-index: 1;">
                                    <tr style="font-size: 14px; background-color: #B4CAEB;">
                                        <th scope="col" style="width: 30%;">Date</th>
                                        <th scope="col" style="width: 30%;">Number Of Patient</th>
                                        <th scope="col" style="width: 30%;">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($monthlyReports as $monthlyReport)
                                    <tr>
                                        <td>{{ $monthlyReport['month'] }}</td>
                                        <td>{{ $monthlyReport['numberOfPatients'] }}</td>
                                        <td>Rs.{{ $monthlyReport['totalAmount'] }}</td>
                                    </tr>
                                @endforeach  
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <div class="tab-pane fade" id="annual" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="d-flex flex-column flex-md-row py-2 align-items-center justify-content-between">
                            <div class="d-flex">
                            <input style="font-size: 12px;" type="text" class="form-control" id="year"
                                    name="medi_name_de" placeholder="Search Year" value=""
                                    onkeyup="searchFunction2()">
                            </div>
                            <button class="btn btn-primary" onclick="printTable3()"
style="border-radius:5px;"                            >Print Table</button>

                            @error('medi_name_de')
                            <div role="alert" id="alert-dialog"
                                class="alert m-2 rounded alert-danger alert-dismissible fade show flex-end">
                               Name required<button id='close-alert' type="button" class="close"
                                    data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button></div>
                            @enderror
                        </div>
                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                            <table id="example3" class="table table-bordered" style="background-color: #e6eef4;">
                                <thead style="position: sticky; top: 0; z-index: 1;">
                                <tr style="font-size: 14px; background-color: #B4CAEB;">
                                        <th scope="col" style="width: 30%;">Date</th>
                                        <th scope="col" style="width: 30%;">Number Of Patient</th>
                                        <th scope="col" style="width: 30%;">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($yearlyReports as $yearlyReport)
                                    <tr>
                                        <td>{{ $yearlyReport['year'] }}</td>
                                        <td>{{ $yearlyReport['numberOfPatients'] }}</td>
                                        <td>Rs.{{ $yearlyReport['totalAmount'] }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade show" id="inv" role="tabpanel" aria-labelledby="inv-tab">
                        <div class="d-flex flex-column flex-md-row py-2 align-items-center justify-content-between">
                            <div class="d-flex">
                                <input style="font-size: 12px;" type="text" class="form-control" id="invInput"
                                    name="invInput" placeholder="Search Investigation" value=""
                                    onkeyup="searchFunction3()">
                            </div>
                            <button class="btn btn-primary" onclick="printTable4()"
style="border-radius:5px;"                            >Print Table</button>

                            @error('medi_name_de')
                            <div role="alert" id="alert-dialog"
                                class="alert m-2 rounded alert-danger alert-dismissible fade show flex-end">
                                Name required<button id='close-alert' type="button" class="close"
                                    data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button></div>
                            @enderror
                        </div>


                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                            <table id="example4" class="table table-bordered" style="background-color: #e6eef4;">
                                <thead style="position: sticky; top: 0; z-index: 1;">
                                    <tr style="font-size: 14px; background-color: #B4CAEB;">
                                        <th scope="col" style="width: 60%;">Investigation Category</th>
                                        <th scope="col" style="width: 40%;">Number Of Patients</th>


                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($groupedDetails as $detail)
                                <tr>
                                    <td>{{ $detail['investtigation'] }}</td>
                                    <td>{{ $detail['patient_count'] }}</td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    function searchFunction1() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("daily");
            filter = input.value.toUpperCase();
            table = document.getElementById("example1");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
        function searchFunction() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("medi_name_de");
            filter = input.value.toUpperCase();
            table = document.getElementById("example2");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
        function searchFunction2() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("year");
            filter = input.value.toUpperCase();
            table = document.getElementById("example3");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
        function searchFunction3() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("invInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("example4");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

    function printTable() {
        var printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Table</title></head><body>');
        printWindow.document.write('<h2>Daily Report</h2>');
        printWindow.document.write(document.getElementById('example1').outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
    function printTable2() {
        var printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Table</title></head><body>');
        printWindow.document.write('<h2>Monthly Report</h2>');
        printWindow.document.write(document.getElementById('example2').outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
    function printTable3() {
        var printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Table</title></head><body>');
        printWindow.document.write('<h2>Yearly Report</h2>');
        printWindow.document.write(document.getElementById('example3').outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
        function printTable4() {
        var printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Table</title></head><body>');
        printWindow.document.write('<h2>Investigation Report</h2>');
        printWindow.document.write(document.getElementById('example4').outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }
</script>

    @endsection
    @include('footer')
</body>

</html>