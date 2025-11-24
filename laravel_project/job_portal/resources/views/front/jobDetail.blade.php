@extends('front.layouts.app')
@section('main')
<section class="section-4 bg-2">    
    <div class="container pt-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('jobs')}}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Back to Jobs</a></li>
                    </ol>
                </nav>
            </div>
        </div> 
    </div>
    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-md-8">
                @include('front.message')
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                <div class="jobs_conetent">
                                    <a href="#">
                                        <h4>{{$job->title}}</h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location">
                                            <p> <i class="fa fa-map-marker"></i>{{$job->location}}</p>
                                        </div>
                                        <div class="location">
                                            <p> <i class="fa fa-clock-o"></i>{{$job->jobType->name}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="jobs_right">
                                <div class="apply_now {{($count == 1)?'saved-job':''}}">
                                    <a class="heart_mark" href="javascript:void(0);" onclick="saveJob('{{ $job->id}}')"> <i class="fa fa-heart-o" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        <div class="single_wrap">
                            <h4>Job description</h4>
                            {!! nl2br($job->description)!!}
                        </div>
                        
                        @if (!empty($job->responsibility))
                        <div class="single_wrap">
                            <h4>Responsibility</h4>
                            {!! nl2br($job->responsibility)!!}
                        </div>
                        @endif

                        @if (!empty($job->qualifications))
                        <div class="single_wrap">
                            <h4>Qualifications</h4>
                            {!! nl2br($job->qualifications)!!}
                        </div>
                        @endif

                        @if (!empty($job->benefits))
                        <div class="single_wrap">
                            <h4>Benefits</h4>
                            {!! nl2br($job->benefits)!!}
                        </div>
                        @endif
                        
                        <div class="border-bottom"></div>
                        <div class="pt-3 text-end">
                            @if (Auth::check())
                                <a href="#" onclick="saveJob('{{ $job->id }}');" class="btn btn-secondary">Save</a>
                                <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#applyJobModal">
    Apply
</a>

                            @else
                                <a href="javascript:void(0);" class="btn btn-secondary disabled">Login to Save</a>
                                <a href="javascript:void(0);" class="btn btn-primary disabled">Login to Apply</a>
                            @endif
                        </div>
                    </div>
                </div>


                @if(Auth::user())
                    @if(Auth::user()->id== $job->user_id)

                <div class="card shadow border-0 mt-4">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                <div class="jobs_conetent">
                                    
                                        <h4>Applicants</h4>
                                   
                                    
                                </div>
                            </div>
                            <div class="jobs_right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="descript_wrap white-bg">
                        
                        <table class="table table-striped">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Applied Date</th>
                            </tr>
                            @if($applications->isNotEmpty())
                                @foreach ( $applications as $application )
                                <tr>
                                    <td>{{$application->user->name}}</td>
                                    <td>{{$application->user->email}}</td>
                                    <td>{{$application->user->mobile}}</td>
                                    <td>
                                        {{\Carbon\Carbon::parse($application->applied_date)->format('d M,Y')}}
                                    </td>
                                    <td>
                                          <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#applicantDetailsModal{{ $application->id }}">
                                          View Details
                                                         </button>
                                    </td>

                                </tr>
                                @endforeach
                                @foreach ($applications as $application)
                        <!-- Modal for Applicant Details -->
                        <div class="modal fade" id="applicantDetailsModal{{ $application->id }}" tabindex="-1" aria-labelledby="applicantDetailsModalLabel{{ $application->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Applicant: {{ $application->user->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Email:</strong> {{ $application->user->email }}</p>
                                <p><strong>Mobile:</strong> {{ $application->user->mobile }}</p>
                                <p><strong>Expected Salary:</strong> ₹{{ number_format($application->expected_salary, 2) }}</p>

                                <p><strong>Cover Letter:</strong></p>
                                <div class="border p-2" style="white-space: pre-wrap;">{{ $application->cover_letter }}</div>

                                <p><strong>Resume:</strong>
                                    @if($application->resume)
                                        <a href="{{ asset('storage/'.$application->resume) }}" target="_blank" class="btn btn-primary btn-sm">Download Resume</a>
                                    @else
                                        <span class="text-muted">No resume uploaded</span>
                                    @endif
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </div>
                        </div>
                        @endforeach

                                
                                @else
                                <tr>
                                    <td colspan="3">Applicants not found</td>
                                </tr>
                            @endif
                            
                        </table>
                        
                        
                    </div>
                </div>
                @endif
                @endif
            </div>
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summery</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Published on: <span>{{\Carbon\Carbon::parse($job->created_at)->format('d M,Y')}}</span></li>
                                <li>Vacancy: <span>{{$job->vacancy}}</span></li>
                                
                                @if (!empty($job->salary))
                                <li>Salary: <span>{{$job->salary}}</span></li>
                                @endif

                                <li>Location: <span>{{$job->location}}</span></li>
                                <li>Job Nature: <span>{{$job->jobType->name}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Company Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span>{{$job->company_name}}</span></li>

                                @if (!empty($job->company_location))
                                <li>Location: <span>{{$job->company_location}}</span></li>
                                @endif

                                @if (!empty($job->company_website))
                                <li>Website: <span><a href="{{$job->company_website}}">{{$job->company_website}}</a></span></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>
<!-- Job Application Modal -->
<div class="modal fade" id="applyJobModal" tabindex="-1" aria-labelledby="applyJobModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="jobApplicationForm" enctype="multipart/form-data" method="POST" action="{{ route('applyJob') }}">
      @csrf
      <input type="hidden" name="job_id" value="{{ $job->id }}">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="applyJobModalLabel">Apply for {{ $job->title }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label for="cover_letter" class="form-label">Cover Letter</label>
                <textarea class="form-control" name="cover_letter" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label for="resume" class="form-label">Resume (PDF only)</label>
                <input type="file" name="resume" accept="application/pdf" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="expected_salary" class="form-label">Expected Salary</label>
                <input type="number" name="expected_salary" class="form-control">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Submit Application</button>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection

@section('customJs')
<script type="text/javascript">
function applyJob(id)
{
    if(confirm("Are you sure you want to apply on this job?")){
        $.ajax({
            url: '{{ route("applyJob") }}',
            type: 'POST',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(response){
                let alertType = response.status ? 'success' : 'danger';
                $('.job_details_area').prepend(
                    '<div class="alert alert-' + alertType + '">' + response.message + '</div>'
                );
            }
        });
    }
}


$('#jobApplicationForm').submit(function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);

    $.ajax({
        url: '{{ route("applyJob") }}',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            let alertType = response.status ? 'success' : 'danger';
            $('.job_details_area').prepend(
                '<div class="alert alert-' + alertType + '">' + response.message + '</div>'
            );
            if (response.status) {
                $('#applyJobModal').modal('hide');
                $('#jobApplicationForm')[0].reset();
            }
        },
        error: function(xhr) {
            console.log("Error:", xhr.responseText);
        }
    });
});


function saveJob(id)
{
    $.ajax({
        url: '{{ route("saveJob") }}',
        type: 'POST',
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(response) {
            let alertType = response.status ? 'success' : 'danger';
            let message = response.status ? 'Job saved successfully.' : 'You already saved this job.';
            $('.job_details_area').prepend(
                '<div class="alert alert-' + alertType + '">' + message + '</div>'
            );
        },
        error: function(xhr) {
            console.log("An error occurred while saving the job:", xhr.responseText);
        }
    });
}
</script>
@endsection