<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container-custom {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .dataTables_wrapper .dt-buttons {
            margin-bottom: 15px;
        }
        .btn-group .btn {
            margin-right: 5px;
            background-color: #555;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 3px;
            font-size: 14px;
        }
        .btn-group .btn:hover {
            background-color: #333;
        }
        table.dataTable thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .pagination-info {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <h2 class="mb-4">Employee Data</h2>

        <!-- Export Buttons -->
        <div class="btn-group mb-3" role="group">
            <button type="button" class="btn" onclick="copyTable()">Copy</button>
            <a href="{{ route('employees.export') }}" class="btn">Excel</a>
            <button type="button" class="btn" onclick="exportCSV()">CSV</button>
            <button type="button" class="btn" onclick="window.print()">Print</button>
        </div>

        <!-- Search Box -->
        <div class="mb-3" style="float: right; width: 200px;">
            <input type="text" id="searchBox" class="form-control" placeholder="Search:">
        </div>
        <div style="clear: both;"></div>

        <!-- Employee Table -->
        <table id="employeeTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Office</th>
                    <th>Age</th>
                    <th>Start date</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->position }}</td>
                        <td>{{ $employee->office }}</td>
                        <td>{{ $employee->age }}</td>
                        <td>{{ $employee->start_date }}</td>
                        <td>${{ number_format($employee->salary, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination Info -->
        <div class="pagination-info d-flex justify-content-between align-items-center">
            <div>
                Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} entries
            </div>
            <div>
                {{ $employees->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Search functionality
        document.getElementById('searchBox').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#employeeTable tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        // Copy table to clipboard
        function copyTable() {
            const table = document.getElementById('employeeTable');
            const range = document.createRange();
            range.selectNode(table);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);
            document.execCommand('copy');
            window.getSelection().removeAllRanges();
            alert('Table copied to clipboard!');
        }

        // Export to CSV
        function exportCSV() {
            const rows = document.querySelectorAll('#employeeTable tr');
            let csv = [];

            rows.forEach(row => {
                const cols = row.querySelectorAll('td, th');
                const csvRow = [];
                cols.forEach(col => csvRow.push(col.innerText));
                csv.push(csvRow.join(','));
            });

            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('href', url);
            a.setAttribute('download', 'employees.csv');
            a.click();
        }
    </script>
</body>
</html>
