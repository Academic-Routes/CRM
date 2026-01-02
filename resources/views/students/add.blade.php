@extends('layouts.app')

@section('title', 'Add Student | AR Education')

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
            <h4 class="mb-0">Add Student</h4>
        </div>
    </div>
</div>

<form id="student-form" action="{{ url('/add-student') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Basic Details</h5>
                    
                    <div class="row">
                        <div class="col-lg-6">
                            <label>Name *</label>
                            <input name="name" type="text" class="form-control" placeholder="Enter student name" required>
                        </div>
                        <div class="col-lg-6">
                            <label>Phone Number *</label>
                            <input name="phone" type="text" class="form-control" placeholder="Enter phone number" required>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Email</label>
                            <input name="email" type="email" class="form-control" placeholder="Enter email address">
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
                            <select class="form-control" name="country" id="country">
                                <option value="">Select Country</option>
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
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Intake Year</label>
                            <select class="form-control" name="intake_year">
                                <option value="">Select Intake Year</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                                <option value="2027">2027</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label>Intake Month</label>
                            <select class="form-control" name="intake_month">
                                <option value="">Select Intake Month</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Desired University</label>
                            <input name="desired_university" type="text" class="form-control" placeholder="Enter desired university">
                        </div>
                        <div class="col-lg-6">
                            <label>Desired Course</label>
                            <input name="desired_course" type="text" class="form-control" placeholder="Enter desired course">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <label>Married Status</label>
                            <select class="form-control" name="married_status">
                                <option value="">Select Status</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label>Source of Lead</label>
                            <select class="form-control" name="lead_source" id="lead-source">
                                <option value="">Select Source</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Walk in">Walk in</option>
                                <option value="Phone call">Phone call</option>
                                <option value="Website">Website</option>
                                <option value="Other Agency">Other Agency</option>
                                <option value="Referral">Referral</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="referral-row" style="display:none;">
                        <div class="col-lg-6">
                            <label>Referred By Whom</label>
                            <input type="text" class="form-control" name="referral_by" placeholder="Enter referrer name">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="agency-row" style="display:none;">
                        <div class="col-lg-6">
                            <label>Agency Name</label>
                            <input type="text" class="form-control" name="agency_name" placeholder="Enter agency name">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-lead-row" style="display:none;">
                        <div class="col-lg-6">
                            <label>Please Specify</label>
                            <input type="text" class="form-control" name="other_lead_source" placeholder="Please specify">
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
                    
                    <div class="row mt-3">
                        <div class="col-lg-4">
                            <label>Bachelor Type</label>
                            <select class="form-control" name="bachelor_type">
                                <option value="">Select Bachelor Type</option>
                                <option value="2 Years">2 Years</option>
                                <option value="3 Years">3 Years</option>
                                <option value="4 Years">4 Years</option>
                                <option value="5 Years">5 Years</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label>Target Qualification</label>
                            <input name="target_qualification" type="text" class="form-control" placeholder="Enter target qualification">
                        </div>
                        <div class="col-lg-4">
                            <label>English Test</label>
                            <select class="form-control" name="english_test" id="english-test">
                                <option value="">Select English Test</option>
                                <option value="IELTS">IELTS</option>
                                <option value="TOEFL">TOEFL</option>
                                <option value="PTE">PTE</option>
                                <option value="Duolingo">Duolingo</option>
                                <option value="Other">Other</option>
                                <option value="Not Taken">Not Taken</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-3" id="english-score-row" style="display:none;">
                        <div class="col-lg-6">
                            <label>English Score</label>
                            <input name="english_score" type="text" class="form-control" placeholder="Enter English test score">
                        </div>
                    </div>
                    
                    <div class="row mt-2" id="other-english-row" style="display:none;">
                        <div class="col-lg-6">
                            <label>Other English Test</label>
                            <input type="text" class="form-control" name="other_english_test" placeholder="Specify other English test">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Photo Upload</h5>
                    <input name="file" type="file" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col">
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-danger" onclick="window.history.back()">Cancel</button>
                <button type="submit" class="btn btn-success">Save Student</button>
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

    // Form submission
    document.getElementById('student-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        
        fetch('{{ url("/add-student") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                document.getElementById('student-form').reset();
                document.getElementById('other-country-row').style.display = 'none';
                document.getElementById('other-qualification-row').style.display = 'none';
                document.getElementById('referral-row').style.display = 'none';
                document.getElementById('agency-row').style.display = 'none';
                document.getElementById('other-lead-row').style.display = 'none';
                document.getElementById('english-score-row').style.display = 'none';
                document.getElementById('other-english-row').style.display = 'none';
            }
        })
        .catch(error => {
            showToast('An error occurred. Please try again.', 'error');
        });
    });
});
</script>
@endsection