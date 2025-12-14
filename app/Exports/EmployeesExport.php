<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::select('name', 'position', 'office', 'age', 'start_date', 'salary')->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Position',
            'Office',
            'Age',
            'Start Date',
            'Salary',
        ];
    }
}
