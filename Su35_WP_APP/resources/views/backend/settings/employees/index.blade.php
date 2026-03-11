@extends('backend.layout.master')

@section('main_content')

<div class="content-wrapper">

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Employees</h1>
        </div>

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>

            <li class="breadcrumb-item active">
              <a href="{{ url('/employees/create') }}" class="btn btn-outline-info">
                <i class="fas fa-plus"></i> Add New Employee
              </a>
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

          <div class="card">

            <div class="card-header border-0">
              <h3 class="card-title">Employees</h3>
            </div>


            <div class="card-body table-responsive p-0">

              <table class="table table-striped table-valign-middle">

                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                  </tr>
                </thead>

                <tbody>

                  @if($employees->isEmpty())

                  <tr>
                    <td colspan="7" class="text-danger text-center">
                      No Data Found!
                    </td>
                  </tr>

                  @else

                  @foreach($employees as $key => $value)

                  <tr>

                    <td>
                      <img src="{{ asset('assets/dist/img/default-150x150.png') }}"
                           class="img-circle img-size-32 mr-2">

                      {{ $employees->firstItem() + $key }}
                    </td>

                    <td>{{ $value->full_name }}</td>

                    <td>{{ $value->email }}</td>

                    <td>{{ $value->phone_number }}</td>

                    <td>{{ ucfirst($value->gender) }}</td>

                    <td>
                      <button class="btn btn-sm btn-{{ $value->status == 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($value->status) }}
                      </button>
                    </td>

                    <td>

                      <!-- Edit -->
                      <a href="{{ url('employees/'.$value->employee_id.'/edit') }}"
                         class="btn btn-outline-primary">
                        <i class="fas fa-edit"></i>
                      </a>

                      <!-- Delete -->
                      <form action="{{ url('employees/'.$value->employee_id) }}"
                            method="POST"
                            style="display:inline-block;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger"
                                onclick="return confirm('Are you sure you want to delete this employee?');">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>

                      <!-- View -->
                      <a href="{{ url('employees/'.$value->employee_id) }}"
                         class="btn btn-outline-info">
                        <i class="fas fa-eye"></i>
                      </a>

                    </td>

                  </tr>

                  @endforeach

                  @endif

                </tbody>

              </table>

            </div>


            <div class="card-footer">
              <div class="d-flex justify-content-start">
                {{ $employees->links() }}
              </div>
            </div>


          </div>

        </div>
      </div>

    </div>
  </div>

</div>

@endsection


@section('alert_msg')

<script>

@if (session('success'))
    toastr.success("{{ session('success') }}");
@endif

</script>

@endsection