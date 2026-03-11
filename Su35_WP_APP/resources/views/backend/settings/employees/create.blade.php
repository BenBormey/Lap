@extends('backend.layout.master')

@section('main_content')

<div class="content-wrapper">

<div class="content-header">
<div class="container-fluid">

<div class="row mb-2">

<div class="col-sm-6">
<h1 class="m-0">Create Employee</h1>
</div>

<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">

<li class="breadcrumb-item">
<a href="{{ url('/employees') }}">
<i class="fas fa-arrow-left"></i> Back
</a>
</li>

<li class="breadcrumb-item active">
Create Employee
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
<h3 class="card-title">Fill Form</h3>
</div>


<form action="{{ url('/employees') }}" method="POST">
@csrf

<div class="card-body">


<div class="form-group">
<label>Full Name</label>

<input type="text"
class="form-control"
name="full_name"
value="{{ old('full_name') }}"
placeholder="Enter Full Name">

</div>



<div class="form-group">
<label>Gender</label>

<select class="form-control" name="gender">

<option value="">Select Gender</option>
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Other</option>

</select>

</div>



<div class="form-group">
<label>Date of Birth</label>

<input type="date"
class="form-control"
name="dob">

</div>



<div class="form-group">
<label>National ID</label>

<input type="text"
class="form-control"
name="national_id">

</div>



<div class="form-group">
<label>Email</label>

<input type="email"
class="form-control"
name="email">

</div>



<div class="form-group">
<label>Phone Number</label>

<input type="text"
class="form-control"
name="phone_number">

</div>



<div class="form-group">
<label>Address</label>

<textarea class="form-control"
name="address"
rows="3"></textarea>

</div>



<div class="form-group">
<label>Hire Date</label>

<input type="date"
class="form-control"
name="hire_date">

</div>



<div class="form-group">
<label>Department</label>

<select class="form-control" name="department_id">

<option value="">Select Department</option>

@foreach($departments as $dept)

<option value="{{ $dept->department_id }}">
{{ $dept->department_name }}
</option>

@endforeach

</select>

</div>



<div class="form-group">
<label>Position</label>

<select class="form-control" name="position_id">

<option value="">Select Position</option>

@foreach($positions as $pos)

<option value="{{ $pos->position_id }}">
{{ $pos->position_title }}
</option>

@endforeach

</select>

</div>



<div class="form-group">
<label>Employee Type</label>

<select class="form-control" name="employee_type">

<option value="">Select Type</option>
<option value="full_time">Full Time</option>
<option value="part_time">Part Time</option>
<option value="contract">Contract</option>

</select>

</div>



<div class="form-group">
<label>Status</label>

<select class="form-control" name="status">

<option value="active">Active</option>
<option value="inactive">Inactive</option>
<option value="terminated">Terminated</option>

</select>

</div>


</div>


<div class="card-footer">

<button type="submit" class="btn btn-primary">
Save Employee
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