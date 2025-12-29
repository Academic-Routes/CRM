@extends('layouts.app')

@section('title', 'Add Student | AR Education')

@push('styles')
<!-- select2 css -->
<link href="{{ asset('assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

<style>
    .select2-container .select2-selection--single {
        height: 38px;
        padding-right: 30px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        right: 5px;
    }
</style>

<!-- dropzone css -->
<link href="{{ asset('assets/libs/dropzone/min/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Add Student</h4>
        </div>
    </div>
</div>

<form id="student-form" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="student-store-url" value="{{ route('students.store') }}">
    
    <div class="row">
        <div class="col-lg-12">
            <div id="addstudent-accordion" class="custom-accordion">
                
                <!-- Basic Details -->
                <div class="card">
                    <a href="#addstudent-basicinfo-collapse" class="text-dark" data-bs-toggle="collapse" aria-expanded="true" aria-controls="addstudent-basicinfo-collapse">
                        <div class="p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="font-size-16 mb-1">Basic Details</h5>
                                <p class="text-muted mb-0">Fill all information below</p>
                            </div>
                            <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                        </div>
                    </a>
                    <div id="addstudent-basicinfo-collapse" class="collapse show" data-bs-parent="#addstudent-accordion">
                        <div class="p-4 border-top">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label>Name</label>
                                    <input name="name" type="text" class="form-control" placeholder="Enter student name">
                                </div>
                                <div class="col-lg-6">
                                    <label>Email</label>
                                    <input name="email" type="email" class="form-control" placeholder="Enter email address">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-lg-6">
                                    <label>Phone Number</label>
                                    <input name="phone" type="text" class="form-control" placeholder="Enter phone number">
                                </div>
                                <div class="col-lg-6">
                                    <label>Passport Number</label>
                                    <input name="passport" type="text" class="form-control" placeholder="Enter passport number">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-lg-6">
                                    <label>Date of Birth</label>
                                    <input name="dob" type="date" class="form-control">
                                </div>
                                <div class="col-lg-6">
                                    <label>Country</label>
                                    <select class="form-control select2" name="country" id="country">
                                        <option>Select Country</option>
                                        <option value="UK">UK</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Japan">Japan</option>
                                        <option value="USA">USA</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2" id="other-country-row" style="display:none;">
                                <div class="col-lg-6">
                                    <label>Other Country</label>
                                    <input type="text" class="form-control" name="other_country" placeholder="Enter country name">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Educational Details -->
                <div class="card mt-2">
                    <a href="#addstudent-education-collapse" class="text-dark collapsed" data-bs-toggle="collapse" aria-expanded="false" aria-controls="addstudent-education-collapse">
                        <div class="p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="font-size-16 mb-1">Educational Details</h5>
                                <p class="text-muted mb-0">Fill all information below</p>
                            </div>
                            <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                        </div>
                    </a>
                    <div id="addstudent-education-collapse" class="collapse" data-bs-parent="#addstudent-accordion">
                        <div class="p-4 border-top">
                            <div class="row">
                                <div class="col-lg-4">
                                    <label>Last Qualification</label>
                                    <select class="form-control select2" name="last_qualification" id="last-qualification">
                                        <option>Select Qualification</option>
                                        <option value="+2">Higher Secondary (+2)</option>
                                        <option value="Diploma">Diploma</option>
                                        <option value="Bachelor">Bachelor's Degree</option>
                                        <option value="Masters">Master's Degree</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <label>Score/Grade</label>
                                    <input name="score" type="text" class="form-control" placeholder="Enter score or grade">
                                </div>
                                <div class="col-lg-4">
                                    <label>Year of Completion</label>
                                    <input name="passed_year" type="number" class="form-control" placeholder="Enter year" min="1990" max="2030">
                                </div>
                            </div>
                            <div class="row mt-2" id="other-qualification-row" style="display:none;">
                                <div class="col-lg-6">
                                    <label>Specify Other Qualification</label>
                                    <input type="text" class="form-control" name="other_qualification" placeholder="Enter qualification details">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Photo Upload -->
                <div class="card mt-2">
                    <a href="#addstudent-photo-collapse" class="text-dark collapsed" data-bs-toggle="collapse" aria-expanded="false" aria-controls="addstudent-photo-collapse">
                        <div class="p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="font-size-16 mb-1">Photo Upload</h5>
                                <p class="text-muted mb-0">Upload student photo</p>
                            </div>
                            <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                        </div>
                    </a>
                    <div id="addstudent-photo-collapse" class="collapse" data-bs-parent="#addstudent-accordion">
                        <div class="p-4 border-top">
                            <input name="file" type="file" accept="image/*">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col ms-auto">
            <div class="d-flex flex-wrap gap-2">
                <a href="#" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success">Save</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('.select2').select2();

    // Show/hide other country input
    $('#country').on('change', function() {
        if ($(this).val() === 'Others') {
            $('#other-country-row').show();
        } else {
            $('#other-country-row').hide();
        }
    });

    // Show/hide other qualification input
    $('#last-qualification').on('change', function() {
        if ($(this).val() === 'Others') {
            $('#other-qualification-row').show();
        } else {
            $('#other-qualification-row').hide();
        }
    });

    // AJAX form submission
    $('#student-form').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        var url = $('#student-store-url').val();
        
        console.log('Form URL:', url); // Debug log
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#student-form')[0].reset();
                    $('.select2').val(null).trigger('change');
                    $('#other-country-row, #other-qualification-row').hide();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
                
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        var input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    });
                } else if (xhr.status === 404) {
                    alert('Endpoint not found. Check your AJAX URL.');
                } else {
                    alert('An error occurred: ' + (xhr.responseJSON?.message || error));
                }
            }
        });
    });
});
</script>
@endpush
