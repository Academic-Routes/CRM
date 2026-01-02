@extends('layouts.app')

@section('title', 'Edit Student | AR Education')

@push('styles')
<style>
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #28a745;
    color: white;
    padding: 15px 20px;
    border-radius: 5px;
    z-index: 9999;
    display: none;
}
.toast.error {
    background: #dc3545;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Edit Student</h4>
            <a href="{{ url('/student-list') }}" class="btn btn-primary">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<form id="student-form" action="{{ url('/students/' . $student->id . '/update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Basic Details</h5>
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <label>Name *</label>
                            <input name="name" type="text" class="form-control" placeholder="Enter student name" value="{{ $student->name }}" required>
                        </div>
                        <div class="col-lg-6">
                            <label>Phone Number *</label>
                            <input name="phone" type="text" class="form-control" placeholder="Enter phone number" value="{{ $student->phone }}" required>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Email</label>
                            <input name="email" type="email" class="form-control" placeholder="Enter email address" value="{{ $student->email }}">
                        </div>
                        <div class="col-lg-6">
                            <label>Passport Number</label>
                            <input name="passport" type="text" class="form-control" placeholder="Enter passport number" value="{{ $student->passport }}">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Date of Birth</label>
                            <input name="dob" type="date" class="form-control" value="{{ $student->dob }}">
                        </div>
                        <div class="col-lg-6">
                            <label>Country</label>
                            <select class="form-control" name="country" id="country">
                                <option value="">Select Country</option>
                                <option value="UK" {{ $student->country === 'UK' ? 'selected' : '' }}>UK</option>
                                <option value="Australia" {{ $student->country === 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="Canada" {{ $student->country === 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Japan" {{ $student->country === 'Japan' ? 'selected' : '' }}>Japan</option>
                                <option value="USA" {{ $student->country === 'USA' ? 'selected' : '' }}>USA</option>
                                <option value="Others" {{ $student->country === 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-country-row" style="display:{{ $student->country === 'Others' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Other Country</label>
                            <input type="text" class="form-control" name="other_country" placeholder="Enter country name" value="{{ $student->other_country }}">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Intake Year</label>
                            <select class="form-control" name="intake_year">
                                <option value="">Select Intake Year</option>
                                <option value="2024" {{ $student->intake_year === '2024' ? 'selected' : '' }}>2024</option>
                                <option value="2025" {{ $student->intake_year === '2025' ? 'selected' : '' }}>2025</option>
                                <option value="2026" {{ $student->intake_year === '2026' ? 'selected' : '' }}>2026</option>
                                <option value="2027" {{ $student->intake_year === '2027' ? 'selected' : '' }}>2027</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label>Intake Month</label>
                            <select class="form-control" name="intake_month">
                                <option value="">Select Intake Month</option>
                                @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                                    <option value="{{ $month }}" {{ $student->intake_month === $month ? 'selected' : '' }}>{{ $month }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Desired University</label>
                            <input name="desired_university" type="text" class="form-control" placeholder="Enter desired university" value="{{ $student->desired_university }}">
                        </div>
                        <div class="col-lg-6">
                            <label>Desired Course</label>
                            <input name="desired_course" type="text" class="form-control" placeholder="Enter desired course" value="{{ $student->desired_course }}">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Married Status</label>
                            <select class="form-control" name="married_status">
                                <option value="">Select Status</option>
                                <option value="Single" {{ $student->married_status === 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ $student->married_status === 'Married' ? 'selected' : '' }}>Married</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label>Source of Lead</label>
                            <select class="form-control" name="lead_source" id="lead-source">
                                <option value="">Select Source</option>
                                <option value="Social Media" {{ $student->lead_source === 'Social Media' ? 'selected' : '' }}>Social Media</option>
                                <option value="Walk in" {{ $student->lead_source === 'Walk in' ? 'selected' : '' }}>Walk in</option>
                                <option value="Phone call" {{ $student->lead_source === 'Phone call' ? 'selected' : '' }}>Phone call</option>
                                <option value="Website" {{ $student->lead_source === 'Website' ? 'selected' : '' }}>Website</option>
                                <option value="Other Agency" {{ $student->lead_source === 'Other Agency' ? 'selected' : '' }}>Other Agency</option>
                                <option value="Referral" {{ $student->lead_source === 'Referral' ? 'selected' : '' }}>Referral</option>
                                <option value="Other" {{ $student->lead_source === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="referral-row" style="display:{{ $student->lead_source === 'Referral' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Referred By Whom</label>
                            <input type="text" class="form-control" name="referral_by" placeholder="Enter referrer name" value="{{ $student->referral_by }}">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="agency-row" style="display:{{ $student->lead_source === 'Other Agency' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Agency Name</label>
                            <input type="text" class="form-control" name="agency_name" placeholder="Enter agency name" value="{{ $student->agency_name }}">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-lead-row" style="display:{{ $student->lead_source === 'Other' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Please Specify</label>
                            <input type="text" class="form-control" name="other_lead_source" placeholder="Please specify" value="{{ $student->other_lead_source }}">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Educational Details</h5>
                    
                    <div class="row">
                        <div class="col-lg-4">
                            <label>Last Qualification</label>
                            <select class="form-control" name="last_qualification" id="last-qualification">
                                <option value="">Select Qualification</option>
                                <option value="+2" {{ $student->last_qualification === '+2' ? 'selected' : '' }}>Higher Secondary (+2)</option>
                                <option value="Diploma" {{ $student->last_qualification === 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                <option value="Bachelor" {{ $student->last_qualification === 'Bachelor' ? 'selected' : '' }}>Bachelor's Degree</option>
                                <option value="Masters" {{ $student->last_qualification === 'Masters' ? 'selected' : '' }}>Master's Degree</option>
                                <option value="Others" {{ $student->last_qualification === 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label>Score/Grade</label>
                            <input name="score" type="text" class="form-control" placeholder="Enter score or grade" value="{{ $student->score }}">
                        </div>
                        <div class="col-lg-4">
                            <label>Year of Completion</label>
                            <input name="passed_year" type="number" class="form-control" placeholder="Enter year" min="1990" max="2030" value="{{ $student->passed_year }}">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-qualification-row" style="display:{{ $student->last_qualification === 'Others' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Specify Other Qualification</label>
                            <input type="text" class="form-control" name="other_qualification" placeholder="Enter qualification details" value="{{ $student->other_qualification }}">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-4">
                            <label>Bachelor Type</label>
                            <select class="form-control" name="bachelor_type">
                                <option value="">Select Bachelor Type</option>
                                <option value="2 Years" {{ $student->bachelor_type === '2 Years' ? 'selected' : '' }}>2 Years</option>
                                <option value="3 Years" {{ $student->bachelor_type === '3 Years' ? 'selected' : '' }}>3 Years</option>
                                <option value="4 Years" {{ $student->bachelor_type === '4 Years' ? 'selected' : '' }}>4 Years</option>
                                <option value="5 Years" {{ $student->bachelor_type === '5 Years' ? 'selected' : '' }}>5 Years</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label>Target Qualification</label>
                            <input name="target_qualification" type="text" class="form-control" placeholder="Enter target qualification" value="{{ $student->target_qualification }}">
                        </div>
                        <div class="col-lg-4">
                            <label>English Test</label>
                            <select class="form-control" name="english_test" id="english-test">
                                <option value="">Select English Test</option>
                                <option value="IELTS" {{ $student->english_test === 'IELTS' ? 'selected' : '' }}>IELTS</option>
                                <option value="TOEFL" {{ $student->english_test === 'TOEFL' ? 'selected' : '' }}>TOEFL</option>
                                <option value="PTE" {{ $student->english_test === 'PTE' ? 'selected' : '' }}>PTE</option>
                                <option value="Duolingo" {{ $student->english_test === 'Duolingo' ? 'selected' : '' }}>Duolingo</option>
                                <option value="Other" {{ $student->english_test === 'Other' ? 'selected' : '' }}>Other</option>
                                <option value="Not Taken" {{ $student->english_test === 'Not Taken' ? 'selected' : '' }}>Not Taken</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-3" id="english-score-row" style="display:{{ $student->english_test && $student->english_test !== 'Not Taken' && $student->english_test !== 'Other' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>English Score</label>
                            <input name="english_score" type="text" class="form-control" placeholder="Enter English test score" value="{{ $student->english_score }}">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-english-row" style="display:{{ $student->english_test === 'Other' ? 'block' : 'none' }};">
                        <div class="col-lg-6">
                            <label>Other English Test</label>
                            <input type="text" class="form-control" name="other_english_test" placeholder="Specify other English test" value="{{ $student->other_english_test }}">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Photo Upload</h5>
                    @if($student->photo)
                        <div class="mb-2">
                            <img src="{{ asset($student->photo) }}" alt="Current Photo" class="img-thumbnail" style="max-width: 150px;">
                            <p class="text-muted">Current Photo</p>
                        </div>
                    @endif
                    <input name="file" type="file" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col">
            <div class="d-flex gap-2">
                <a href="{{ url('/student-list') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-success">Update Student</button>
            </div>
        </div>
    </div>
</form>

<div id="toast" class="toast"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function showToast(message, type = 'success') {
    var toast = document.getElementById('toast');
    toast.className = 'toast' + (type === 'error' ? ' error' : '');
    toast.textContent = message;
    toast.style.display = 'block';
    setTimeout(function() {
        toast.style.display = 'none';
    }, 3000);
}

$(document).ready(function() {
    // Show/hide other country input
    $('#country').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-country-row').show();
        } else {
            $('#other-country-row').hide();
        }
    });

    // Show/hide other qualification input
    $('#last-qualification').change(function() {
        if ($(this).val() === 'Others') {
            $('#other-qualification-row').show();
        } else {
            $('#other-qualification-row').hide();
        }
    });

    // Show/hide referral and other lead source inputs
    $('#lead-source').change(function() {
        var value = $(this).val();
        $('#referral-row, #agency-row, #other-lead-row').hide();
        
        if (value === 'Referral') {
            $('#referral-row').show();
        } else if (value === 'Other Agency') {
            $('#agency-row').show();
        } else if (value === 'Other') {
            $('#other-lead-row').show();
        }
    });

    // Show/hide English test related fields
    document.getElementById('english-test').addEventListener('change', function() {
        var value = this.value;
        document.getElementById('english-score-row').style.display = 'none';
        document.getElementById('other-english-row').style.display = 'none';
        
        if (value && value !== 'Not Taken' && value !== 'Other') {
            document.getElementById('english-score-row').style.display = 'block';
        } else if (value === 'Other') {
            document.getElementById('other-english-row').style.display = 'block';
        }
    });

    // Form submission
    document.getElementById('student-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        
        fetch('{{ url("/students/" . $student->id . "/update") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(function() {
                    window.location.href = '{{ url("/student-list") }}';
                }, 1500);
            }
        })
        .catch(error => {
            showToast('An error occurred. Please try again.', 'error');
        });
    });
});
</script>
@endsection