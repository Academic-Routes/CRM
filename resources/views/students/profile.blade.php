@extends('layouts.app')

@section('title', 'Student Profile | AR Education')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Student Profile</h4>
            <a href="{{ url('/student-list') }}" class="btn btn-primary">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-4">
                    @if($student->photo)
                        <img src="{{ asset($student->photo) }}" alt="Student Photo" class="rounded-circle img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="mx-auto" style="width: 150px; height: 150px;">
                            <span class="avatar-title rounded-circle bg-light text-body d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; font-size: 48px;">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>
                <h5 class="mb-1">{{ $student->name }}</h5>
                <p class="text-muted mb-3">#ST{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</p>
                
                <div class="mb-3">
                    @if($student->status === 'Active')
                        <span class="badge bg-success">{{ $student->status }}</span>
                    @elseif($student->status === 'Inactive')
                        <span class="badge bg-danger">{{ $student->status }}</span>
                    @else
                        <span class="badge bg-warning">{{ $student->status }}</span>
                    @endif
                </div>
                
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ url('/students/' . $student->id . '/application') }}" class="btn btn-info btn-sm">
                        <i class="mdi mdi-file-document"></i> View Application
                    </a>
                    <a href="{{ url('/students/' . $student->id . '/edit') }}" class="btn btn-primary btn-sm">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Basic Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Full Name</label>
                        <p class="mb-0 fw-medium">{{ $student->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Phone Number</label>
                        <p class="mb-0 fw-medium">{{ $student->phone }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Email Address</label>
                        <p class="mb-0 fw-medium">{{ $student->email ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Passport Number</label>
                        <p class="mb-0 fw-medium">{{ $student->passport ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Date of Birth</label>
                        <p class="mb-0 fw-medium">{{ $student->dob ? date('d M, Y', strtotime($student->dob)) : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Country</label>
                        <p class="mb-0 fw-medium">{{ $student->country === 'Others' ? $student->other_country : ($student->country ?: 'N/A') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Married Status</label>
                        <p class="mb-0 fw-medium">{{ $student->married_status ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">Join Date</label>
                        <p class="mb-0 fw-medium">{{ $student->created_at->format('d M, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Educational Details</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Last Qualification</label>
                        <p class="mb-0 fw-medium">{{ $student->last_qualification === 'Others' ? $student->other_qualification : ($student->last_qualification ?: 'N/A') }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Score/Grade</label>
                        <p class="mb-0 fw-medium">{{ $student->score ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Year of Completion</label>
                        <p class="mb-0 fw-medium">{{ $student->passed_year ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Bachelor Type</label>
                        <p class="mb-0 fw-medium">{{ $student->bachelor_type ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Target Qualification</label>
                        <p class="mb-0 fw-medium">{{ $student->target_qualification ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">English Test</label>
                        <p class="mb-0 fw-medium">{{ $student->english_test === 'Other' ? $student->other_english_test : ($student->english_test ?: 'N/A') }}</p>
                    </div>
                    @if($student->english_test && $student->english_test !== 'Not Taken' && $student->english_test !== 'Other')
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">English Score</label>
                        <p class="mb-0 fw-medium">{{ $student->english_score ?: 'N/A' }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Study Preferences</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Desired University</label>
                        <p class="mb-0 fw-medium">{{ $student->desired_university ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Desired Course</label>
                        <p class="mb-0 fw-medium">{{ $student->desired_course ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Intake Year</label>
                        <p class="mb-0 fw-medium">{{ $student->intake_year ?: 'N/A' }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Intake Month</label>
                        <p class="mb-0 fw-medium">{{ $student->intake_month ?: 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title mb-4">Lead Information</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Source of Lead</label>
                        <p class="mb-0 fw-medium">{{ $student->lead_source === 'Other' ? $student->other_lead_source : ($student->lead_source ?: 'N/A') }}</p>
                    </div>
                    @if($student->lead_source === 'Referral' && $student->referral_by)
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Referred By</label>
                        <p class="mb-0 fw-medium">{{ $student->referral_by }}</p>
                    </div>
                    @endif
                    @if($student->lead_source === 'Other Agency' && $student->agency_name)
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-muted">Agency Name</label>
                        <p class="mb-0 fw-medium">{{ $student->agency_name }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection