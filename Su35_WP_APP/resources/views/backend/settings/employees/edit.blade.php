@extends('backend.layout.master')

@section('main_content')

<div class="content-wrapper">

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Edit Employee</h1>
        </div>

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">

            <li class="breadcrumb-item">
              <a href="{{ route('employees.index') }}">
                <i class="fas fa-arrow-left"></i> Back
              </a>
            </li>

            <li class="breadcrumb-item active">
              Edit Employee
            </li>

          </ol>
        </div>

      </div>
    </div>
  </div>


  <div class="content">
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-12">

          <div class="card card-primary">

            <div class="card-header">
              <h3 class="card-title">Update Employee</h3>
            </div>


<form action="{{ route('employees.update',$employee->employee_id) }}" method="POST">

@csrf
@method('PUT')

<div class="card-body">


<div class="form-group">
<label>Full Name</label>

<input type="text"
class="form-control"
name="full_name"
value="{{ old('full_name',$employee->full_name) }}">

</div>



<div class="form-group">
<label>Gender</label>

<select class="form-control" name="gender">

<option value="male" {{ $employee->gender=='male'?'selected':'' }}>Male</option>

<option value="female" {{ $employee->gender=='female'?'selected':'' }}>Female</option>

<option value="other" {{ $employee->gender=='other'?'selected':'' }}>Other</option>

</select>

</div>



<div class="form-group">
<label>Date Of Birth</label>

<input type="date"
class="form-control"
name="dob"
value="{{ old('dob',$employee->dob) }}">

</div>



<div class="form-group">
<label>National ID</label>

<input type="text"
class="form-control"
name="national_id"
value="{{ old('national_id',$employee->national_id) }}">

</div>



<div class="form-group">
<label>Email</label>

<input type="email"
class="form-control"
name="email"
value="{{ old('email',$employee->email) }}">

</div>



<div class="form-group">
<label>Phone</label>

<input type="text"
class="form-control"
name="phone_number"
value="{{ old('phone_number',$employee->phone_number) }}">

</div>



<div class="form-group">
<label>Address</label>

<textarea
class="form-control"
name="address"
rows="3">{{ old('address',$employee->address) }}</textarea>

</div>



<div class="form-group">
<label>Hire Date</label>

<input type="date"
class="form-control"
name="hire_date"
value="{{ old('hire_date',$employee->hire_date) }}">

</div>



<div class="form-group">
<label>Department</label>

<select class="form-control" name="department_id">

@foreach($departments as $dept)

<option value="{{ $dept->department_id }}"
{{ $employee->department_id==$dept->department_id?'selected':'' }}>

{{ $dept->department_name }}

</option>

@endforeach

</select>

</div>



<div class="form-group">
<label>Position</label>

<select class="form-control" name="position_id">

@foreach($positions as $pos)

<option value="{{ $pos->position_id }}"
{{ $employee->position_id==$pos->position_id?'selected':'' }}>

{{ $pos->position_name }}

</option>

@endforeach

</select>

</div>



<div class="form-group">
<label>Employee Type</label>

<select class="form-control" name="employee_type">

<option value="full_time" {{ $employee->employee_type=='full_time'?'selected':'' }}>
Full Time
</option>

<option value="part_time" {{ $employee->employee_type=='part_time'?'selected':'' }}>
Part Time
</option>

<option value="contract" {{ $employee->employee_type=='contract'?'selected':'' }}>
Contract
</option>

</select>

</div>



<div class="form-group">
<label>Status</label>

<select class="form-control" name="status">

<option value="active" {{ $employee->status=='active'?'selected':'' }}>
Active
</option>

<option value="inactive" {{ $employee->status=='inactive'?'selected':'' }}>
Inactive
</option>

<option value="terminated" {{ $employee->status=='terminated'?'selected':'' }}>
Terminated
</option>

</select>

</div>



</div>



<div class="card-footer">

<button type="submit" class="btn btn-primary">
Update Employee
</button>

</div>

</form>

          </div>

        </div>

      </div>
    </div>
  </div>

</div>

@endsection