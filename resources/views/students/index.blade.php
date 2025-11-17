@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Student List</h1>

            <!-- Add New Button with Icon -->
            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-plus-circle me-2"></i>Add New
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Students Table -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 70px;">#</th>
                        <th>Student Number</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Last Name</th>
                        <th>Course</th>
                        <th style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <!-- Entry Number (UI only, not DB id) -->
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $student->student_number }}</td>
                        <td>{{ $student->first_name }}</td>
                        <td>{{ $student->middle_name }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->course }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-nowrap">
                                <!-- View Icon Button -->
                                <button type="button"
                                        class="btn btn-sm btn-outline-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewStudentModal{{ $student->id }}"
                                        title="View">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <!-- Edit Icon Button -->
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editStudentModal{{ $student->id }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <!-- Delete Icon Button -->
                                <form action="{{ route('students.destroy', $student->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this student?');"
                                    class="m-0 p-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No students found. Click <strong>Add New</strong> to create one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentLabel">
                    <i class="bi bi-person-plus me-2"></i>Add New Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label for="student_number" class="form-label">Student Number</label>
                    <input type="text" class="form-control" name="student_number" id="student_number" required>
                </div>
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" name="first_name" id="first_name" required>
                </div>
                <div class="mb-3">
                    <label for="middle_name" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" name="middle_name" id="middle_name">
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="last_name" id="last_name" required>
                </div>
                <div class="mb-3">
                    <label for="course" class="form-label">Course</label>
                    <select class="form-control" name="course" id="course" required>
                        <option value="" disabled selected>Select Course</option>
                        <option value="BS Information Technology">BS Information Technology</option>
                        <option value="BS Multimedia Arts">BS Multimedia Arts</option>
                        <option value="BS Computer Science">BS Computer Science</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save
                </button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- View Student Modal -->
@foreach($students as $student)
<div class="modal fade" id="viewStudentModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-eye me-2"></i>View Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">Student Number:</label>
                    <div class="form-control bg-light">{{ $student->student_number }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">First Name:</label>
                    <div class="form-control bg-light">{{ $student->first_name }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Middle Name:</label>
                    <div class="form-control bg-light">{{ $student->middle_name }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Last Name:</label>
                    <div class="form-control bg-light">{{ $student->last_name }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Course:</label>
                    <div class="form-control bg-light">{{ $student->course }}</div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
@endforeach

<!-- Edit Student Modals -->
@foreach($students as $student)
<div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Edit Student
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Student Number</label>
                        <input type="text" class="form-control" name="student_number"
                               value="{{ $student->student_number }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" name="first_name"
                               value="{{ $student->first_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" class="form-control" name="middle_name"
                               value="{{ $student->middle_name }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" name="last_name"
                               value="{{ $student->last_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-control" name="course" required>
                            <option value="BS Information Technology" 
                                @selected($student->course == 'BS Information Technology')>
                                BS Information Technology
                            </option>
                            <option value="BS Multimedia Arts" 
                                @selected($student->course == 'BS Multimedia Arts')>
                                BS Multimedia Arts
                            </option>
                            <option value="BS Computer Science" 
                                @selected($student->course == 'BS Computer Science')>
                                BS Computer Science
                            </option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle me-1"></i>Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
