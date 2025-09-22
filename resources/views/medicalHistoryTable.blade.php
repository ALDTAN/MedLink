<form id="generateForm" action="{{ route('generate.medreport') }}" method="POST">
    @csrf
                                                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
    <table id="example1" class="table table-bordered">
        <thead style="position: sticky; top: 0; z-index: 1;">
            <tr style="font-size: 14px; background-color: #4374BE;">
                <th scope="col"></th>
                <th scope="col">Date</th>
                <th scope="col">Medical Tests</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($patients as $p)
            <input type="text" hidden name="id" value="{{$p->id}}"/>
            @endforeach
            @foreach ($medical_history as $history)
            <tr style="font-size: 13px;">
                <td><input type="checkbox" id="{{ $history->medical_test }}" name="{{ $history->medical_test }}"
                        value="{{ $history->medical_test }}"></td>
                <td>{{ $history->appointment_date }}</td>
                <td>{{ $history->medical_test }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
    {{ $medical_history->links('pagination::bootstrap-4') }}
</div>

    <button class="btn btn-outline-dark" type="submit" id="generateButton">Generate</button>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function () {
    var selectedRows = [];
    var showAlert = true;

    $('input[type="checkbox"]').change(function () {
        var selectedRowData = {
            date: $(this).closest('tr').find('td:eq(1)').text(),
            category: $(this).closest('tr').find('td:eq(2)').text()
        };

        if ($(this).is(':checked')) {
            selectedRows.push(selectedRowData);
        } else {
            selectedRows = selectedRows.filter(function (row) {
                return row.date !== selectedRowData.date && row.category !== selectedRowData.category;
            });
        }
    });

    $('#generateForm').submit(function (event) {
        if (selectedRows.length === 0 && showAlert) {
            alert("No tests selected");
            showAlert = false; // Set flag to false to prevent further alerts
            event.preventDefault(); // Prevent form submission
        } else {
            var pageName = 'Medical Test Report';

            // Clear any existing hidden input fields with the same name
            $('#generateForm').find('input[name^="selectedRows"]').remove();
            $('#generateForm').find('input[name="pageName"]').remove();

            selectedRows.forEach(function (row, index) {
                $('#generateForm').append('<input type="hidden" name="selectedRows[' + index + '][date]" value="' + row.date + '">');
                $('#generateForm').append('<input type="hidden" name="selectedRows[' + index + '][category]" value="' + row.category + '">');
                // Add other properties as needed
            });
            $('#generateForm').append('<input type="hidden" name="pageName" value="' + pageName + '">');
        }
    });
});

</script>