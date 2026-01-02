@extends('layouts.app')

@section('title', 'Student List | AR Education')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Students</h4>
            <div class="page-title-right">
                {{-- <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Student</a></li>
                    <li class="breadcrumb-item active">Students</li>
                </ol> --}}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ url('/add-student') }}" class="btn btn-success waves-effect waves-light">
                            <i class="mdi mdi-plus me-1"></i> Add Student
                        </a>
                        <div class="d-flex gap-2">
                            <select class="form-select" id="status-filter" style="width: 150px;">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="On Hold">On Hold</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            <input type="text" class="form-control" id="search-input" placeholder="Search by name..." value="{{ request('search') }}" style="width: 200px;">
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check text-center">
                                            <input type="checkbox" class="form-check-input" id="studentcheck">
                                            <label class="form-check-label" for="studentcheck"></label>
                                        </div>
                                    </th>
                                    <th style="width: 120px;">Student ID</th>
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Country</th>
                                    <th>Status</th>
                                    <th>Join Date</th>
                                    <th style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                <tr>
                                    <td>
                                        <div class="form-check text-center">
                                            <input type="checkbox" class="form-check-input" id="studentcheck{{ $student->id }}">
                                            <label class="form-check-label" for="studentcheck{{ $student->id }}"></label>
                                        </div>
                                    </td>
                                    
                                    <td><a href="javascript: void(0);" class="text-reset fw-bold">#ST{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</a></td>
                                    <td>
                                        @if($student->photo)
                                            <img src="{{ asset($student->photo) }}" alt="" class="avatar-xs rounded-circle me-2">
                                        @else
                                            <div class="avatar-xs d-inline-block me-2">
                                                <span class="avatar-title rounded-circle bg-light text-body">
                                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                                </span>
                                            </div>
                                        @endif
                                        <a href="{{ url('/students/' . $student->id . '/profile') }}" class="text-dark fw-bold">{{ $student->name }}</a>
                                    </td>
                                    <td>{{ $student->email ?: 'N/A' }}</td>
                                    <td>{{ $student->phone }}</td>
                                    <td>{{ $student->country ?: 'N/A' }}</td>
                                    <td>
                                        <select class="form-select form-select-sm status-dropdown" data-student-id="{{ $student->id }}" style="width: 120px;">
                                            <option value="On Hold" {{ $student->status === 'On Hold' ? 'selected' : '' }}>On Hold</option>
                                            <option value="Active" {{ $student->status === 'Active' ? 'selected' : '' }}>Active</option>
                                            <option value="Inactive" {{ $student->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </td>
                                    <td>{{ $student->created_at->format('d M, Y') }}</td>
                                    <td>
                                        <a href="{{ url('/students/' . $student->id . '/profile') }}" class="me-2 text-info"><i class="uil uil-eye font-size-18"></i></a>
                                        <a href="{{ url('/students/' . $student->id . '/edit') }}" class="me-2 text-primary"><i class="uil uil-pen font-size-18"></i></a>
                                        <a href="javascript:void(0);" class="text-danger delete-student" data-student-id="{{ $student->id }}"><i class="uil uil-trash-alt font-size-18"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No students found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-12 col-md-5">
                            <div class="dataTables_info">
                                Showing {{ $students->firstItem() ?: 0 }} to {{ $students->lastItem() ?: 0 }} of {{ $students->total() }} entries
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-7">
                            <div class="dataTables_paginate paging_simple_numbers float-end">
                                {{ $students->links('custom-pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.status-dropdown').change(function() {
        var studentId = $(this).data('student-id');
        var newStatus = $(this).val();
        var dropdown = $(this);
        
        $.ajax({
            url: '/students/' + studentId + '/status',
            method: 'POST',
            data: {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update dropdown styling based on status
                    dropdown.removeClass('text-warning text-success text-danger');
                    if (newStatus === 'Active') {
                        dropdown.addClass('text-success');
                    } else if (newStatus === 'Inactive') {
                        dropdown.addClass('text-danger');
                    } else {
                        dropdown.addClass('text-warning');
                    }
                }
            },
            error: function() {
                alert('Error updating status');
            }
        });
    });
    
    // Set initial colors
    $('.status-dropdown').each(function() {
        var status = $(this).val();
        if (status === 'Active') {
            $(this).addClass('text-success');
        } else if (status === 'Inactive') {
            $(this).addClass('text-danger');
        } else {
            $(this).addClass('text-warning');
        }
    });
    
    // Delete student
    $('.delete-student').click(function() {
        var studentId = $(this).data('student-id');
        
        if (confirm('Are you sure you want to delete this student?')) {
            $.ajax({
                url: '/students/' + studentId,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                },
                error: function() {
                    alert('Error deleting student');
                }
            });
        }
    });
    
    // Search functionality
    $('#search-input').on('keyup', function() {
        filterTable();
    });
    
    // Status filter functionality
    $('#status-filter').on('change', function() {
        filterTable();
    });
    
    function filterTable() {
        var searchTerm = $('#search-input').val().toLowerCase();
        var statusFilter = $('#status-filter').val();
        
        $('tbody tr').each(function() {
            var studentName = $(this).find('td:nth-child(3) span').text().toLowerCase();
            var studentStatus = $(this).find('.status-dropdown').val();
            
            var nameMatch = studentName.includes(searchTerm);
            var statusMatch = statusFilter === '' || studentStatus === statusFilter;
            
            if (nameMatch && statusMatch) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
});
</script>
@endsection