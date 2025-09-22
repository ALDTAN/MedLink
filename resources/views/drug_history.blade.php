<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Drug History Report</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    {{-- You can add Font Awesome if you use icons like fa-print --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>

    <div class="container mt-5">
        <h4 class="text-center mb-4">Drug History Report</h4>

        @if($patients->isNotEmpty())
            @php
                $patient = $patients[0]; // Get the first patient to avoid loops
            @endphp

            <a href="{{ route('view_patient_details', $patient->id) }}">
                <button type="button" class="btn btn-info btn-sm mb-3"><b><i class="fas fa-arrow-left"></i> Back To Patient</b></button>
            </a>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Patient Information</h5>
                    <p><strong>Name:</strong> {{ $patient->name }}</p>
                    <p><strong>Age:</strong><span id="age"></span></p>
                    <p><strong>Gender:</strong> {{ $patient->gender }}</p>
                    <script>
                        function calculateAgeWithMonths(birthday) {
                            if (!birthday || birthday === '-') {
                                return { years: '-', months: '-' }; // Return default values
                            }
                            const birthDate = new Date(birthday);
                            const currentDate = new Date();
                            if (isNaN(birthDate.getTime())) { // Check for invalid date
                                return { years: '-', months: '-' };
                            }
                            let ageYears = currentDate.getFullYear() - birthDate.getFullYear();
                            let ageMonths = currentDate.getMonth() - birthDate.getMonth();
                            if (currentDate.getDate() < birthDate.getDate()) {
                                ageMonths--;
                            }
                            if (ageMonths < 0) {
                                ageYears--;
                                ageMonths += 12;
                            }
                            return { years: ageYears, months: ageMonths };
                        }

                        const birthday = '{{ $patient->birthday }}';
                        const age = calculateAgeWithMonths(birthday);
                        // A cleaner way to format the age string
                        let ageString = (age.years !== '-' ? age.years + "y " : '') + (age.months !== '-' ? age.months + "m" : '');
                        document.getElementById("age").textContent = " " + (ageString.trim() ? `: ${ageString}`: ': -');
                    </script>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Filter Drugs</h5>
                    <form action="{{ route('drug.histories', ['id' => $patient->id]) }}" method="GET" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="filter_name" class="mr-2">Drug Name:</label>
                            <input type="text" class="form-control" id="filter_name" name="filter_name" value="{{ $filter_name ?? '' }}" placeholder="Enter drug name">
                        </div>
                        <div class="form-group mr-3">
                            <label for="filter_date" class="mr-2">Date:</label>
                            <input type="date" class="form-control" id="filter_date" name="filter_date" value="{{ $filter_date ?? '' }}">
                        </div>
                        <button type="submit" class="btn btn-primary mr-2">Filter</button>
                        <a href="{{ route('drug.histories', ['id' => $patient->id]) }}" class="btn btn-secondary">Clear</a>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Drug History</h5>
                    <form id="generateForm" action="{{ route('drug.report') }}" method="POST">
                        @csrf
                        {{-- Hidden input for the patient ID --}}
                        <input type="hidden" name="id" value="{{ $patient->id }}" />

                        <div class="table-responsive" style="max-height: 55vh; overflow-y: auto;">
                            <table id="drugHistoryTable" class="table table-bordered table-striped">
                                <thead style="position: sticky; top: 0; z-index: 1; background-color: #3498db; color: white;">
                                    <tr>
                                        <th scope="col" style="width: 5%;"><input type="checkbox" id="selectAll"></th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Drug Name</th>
                                        <th scope="col">Dosage</th>
                                        <th scope="col">Period</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($drug_history as $drug)
                                        {{-- Using data-* attributes for robust JavaScript --}}
                                        <tr style="font-size: 13px;"
                                            data-name="{{ $drug->drug }}"
                                            data-dose="{{ $drug->dose }}"
                                            data-period="{{ $drug->period }}">
                                            <td><input type="checkbox" class="row-checkbox"></td>
                                            <td>{{ \Carbon\Carbon::parse($drug->appointment_date)->format('Y-m-d') }}</td>
                                            <td>{{ $drug->drug }}</td>
                                            <td>{{ $drug->dose }}</td>
                                            <td>{{ $drug->period }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No drug history found for the selected criteria.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $drug_history->links('pagination::bootstrap-4') }}
                        </div>

                        <button class="btn btn-outline-dark mt-3" type="submit" id="generateButton">Generate Report from Selected</button>
                    </form>
                </div>
            </div>

        @else
            <div class="alert alert-danger text-center">
                <p>No patient data found.</p>
                <a href="/"><button class="btn btn-primary">Go to Homepage</button></a>
            </div>
        @endif
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function () {
            let selectedRows = []; // Use 'let' for modern JS

            // Logic for the "Select All" checkbox
            $('#selectAll').change(function () {
                const isChecked = $(this).is(':checked');
                $('.row-checkbox').prop('checked', isChecked).trigger('change');
            });

            // Handle individual checkbox changes
            // Using '.row-checkbox' as the selector
            $('#drugHistoryTable').on('change', '.row-checkbox', function () {
                const isChecked = $(this).is(':checked');
                const row = $(this).closest('tr');
                
                // Using the robust data-* attributes to get data
                const rowData = {
                    name: row.data('name'),
                    dose: row.data('dose'),
                    period: row.data('period')
                };
                
                // A unique key to identify the row, e.g., combining name and dose.
                const rowKey = rowData.name + rowData.dose + rowData.period;

                // Remove existing entry to prevent duplicates
                selectedRows = selectedRows.filter(item => (item.name + item.dose + item.period) !== rowKey);

                if (isChecked) {
                    selectedRows.push(rowData);
                }

                console.log(selectedRows); // For debugging purposes
            });


            // Handle the form submission for generating the report
            $('#generateForm').submit(function (event) {
                // First, remove any old hidden inputs to avoid duplicates on resubmission
                $(this).find('input[name^="selectedRows"]').remove();
                
                if (selectedRows.length === 0) {
                    alert('Please select at least one drug to generate a report.');
                    event.preventDefault(); // Stop the form from submitting
                    return;
                }

                // Add hidden input fields for each selected row
                selectedRows.forEach(function (row, index) {
                    $('#generateForm').append(
                        `<input type="hidden" name="selectedRows[${index}][name]" value="${row.name}">` +
                        `<input type="hidden" name="selectedRows[${index}][dose]" value="${row.dose}">` +
                        `<input type="hidden" name="selectedRows[${index}][period]" value="${row.period}">`
                    );
                });

                // The form will now submit with the appended data.
            });
        });
    </script>

</body>
</html>