<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private const DEPARTMENT_OPTIONS = [
        'Sales',
        'IT',
        'HR',
        'Finance',
        'Operations',
        'Marketing',
    ];

    private const MANAGER_OPTIONS = [
        'Aarav Sharma',
        'Priya Verma',
        'Rohan Mehta',
        'Neha Kapoor',
        'Karan Malhotra',
        'Ananya Singh',
    ];

    public function index(Request $request)
    {
        $editingEmployee = null;
        $departments = array_values(array_unique(self::DEPARTMENT_OPTIONS));
        $managers = self::MANAGER_OPTIONS;
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'department' => $request->query('department', ''),
            'manager' => $request->query('manager', ''),
            'joined_from' => $request->query('joined_from', ''),
            'joined_to' => $request->query('joined_to', ''),
        ];

        if (! Schema::hasTable('employees')) {
            $employees = new LengthAwarePaginator([], 0, 5);

            return view('employees.index', compact('employees', 'departments', 'managers', 'editingEmployee', 'filters'));
        }

        $employees = Employee::query()
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where('full_name', 'like', '%'.$filters['search'].'%');
            })
            ->when($filters['department'] !== '', function ($query) use ($filters) {
                $query->where('department_name', $filters['department']);
            })
            ->when($filters['manager'] !== '', function ($query) use ($filters) {
                $query->where('manager_name', $filters['manager']);
            })
            ->when($filters['joined_from'] !== '', function ($query) use ($filters) {
                $query->whereDate('joining_date', '>=', $filters['joined_from']);
            })
            ->when($filters['joined_to'] !== '', function ($query) use ($filters) {
                $query->whereDate('joining_date', '<=', $filters['joined_to']);
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $editId = $request->query('edit');
        if ($editId) {
            $editingEmployee = Employee::find($editId);
        }

        return view('employees.index', compact('employees', 'departments', 'managers', 'editingEmployee', 'filters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'employee_code' => 'required|unique:employees',
            'email' => 'required|email|unique:employees',
            'department_name' => 'required|in:'.implode(',', self::DEPARTMENT_OPTIONS),
            'manager_name' => 'required|in:'.implode(',', self::MANAGER_OPTIONS),
            'joining_date' => 'required|date',
            'phone' => 'required|digits:10',
            'address' => 'required',
        ]);

        Employee::create([
            'full_name' => $this->normalizeName($request->full_name),
            'employee_code' => $request->employee_code,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'department_name' => $request->department_name,
            'manager_name' => $request->manager_name,
            'joining_date' => $request->joining_date,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee Added Successfully');
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'full_name' => ['required', 'regex:/^[A-Za-z\s]+$/'],
            'employee_code' => ['required', Rule::unique('employees')->ignore($employee->id)],
            'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
            'department_name' => 'required|in:'.implode(',', self::DEPARTMENT_OPTIONS),
            'manager_name' => 'required|in:'.implode(',', self::MANAGER_OPTIONS),
            'joining_date' => 'required|date',
            'phone' => 'required|digits:10',
            'address' => 'required',
        ]);

        $employee->update([
            'full_name' => $this->normalizeName($request->full_name),
            'employee_code' => $request->employee_code,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'department_name' => $request->department_name,
            'manager_name' => $request->manager_name,
            'joining_date' => $request->joining_date,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee Updated Successfully');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee Deleted Successfully');
    }

    private function normalizeName(string $name): string
    {
        $clean = preg_replace('/\s+/', ' ', trim($name));

        return mb_convert_case((string) $clean, MB_CASE_TITLE, 'UTF-8');
    }
}
