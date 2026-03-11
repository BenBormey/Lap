<?php

namespace App\Http\Controllers\backend;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->paginate(5);

        return view("backend.settings.employees.index", [
            'employees' => $employees
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $departments = Department::all();
        $positions = Position::all();

        return view("backend.settings.employees.create",[
            'departments'=>$departments,
            'positions'=>$positions
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'full_name'=>'required',
            'gender'=>'required',
            'dob'=>'required',
            'national_id'=>'required',
            'email'=>'required',
            'hire_date'=>'required',
            'department_id'=>'required',
            'position_id'=>'required',
            'employee_type'=>'required',
            'status'=>'required'
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
                ->with('success','Employee Created Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::find($id);

        return view('backend.settings.employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      $employee = Employee::find($id);

$departments = Department::all();
$positions = Position::all();

return view('backend.settings.employees.edit',
compact('employee','departments','positions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'full_name' => 'required',
            'gender' => 'required',
            'dob' => 'required|date',
            'national_id' => 'required',
            'email' => 'required|email',
            'hire_date' => 'required|date',
            'department_id' => 'required',
            'position_id' => 'required',
            'employee_type' => 'required',
            'status' => 'required'
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($validated);

        return redirect()->route('employees.index')
                         ->with('success', 'Employee Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::find($id);

        $employee->delete();

        return redirect()->route('employees.index')
                         ->with('success', 'Employee Deleted Successfully');
    }
}