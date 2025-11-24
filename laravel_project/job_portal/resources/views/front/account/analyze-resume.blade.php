@extends('front.layouts.app') {{-- Adjust this if your layout file is different --}}

@section('main')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">🎯 AI Resume Matcher</h2>

        <form id="resumeForm" class="space-y-5" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="resumeFile" class="mb-2">Upload Your Resume (PDF)</label>
        <input type="file" id="resumeFile" name="resumeFile" accept=".pdf,.doc,.docx" class="w-full border border-gray-300 p-3 rounded-lg" />
    </div>

    <div>
        <label for="jobs" class="block text-gray-700 font-semibold mb-2">Job Descriptions (one per line)</label>
        <textarea id="jobs" name="jobs" class="w-full border border-gray-300 p-3 rounded-lg" rows="3" placeholder="Enter job descriptions here..."></textarea>
    </div>

    <div class="text-center">
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-200">
            🔍 Analyze Resume
        </button>
    </div>
</form>
        <div id="result" class="mt-6 bg-gray-100 p-5 rounded-lg shadow-inner hidden">
            <h3 class="text-xl font-bold text-green-700 mb-3">✅ AI Result:</h3>
            <div id="resultText" class="whitespace-pre-wrap text-gray-800 text-sm"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
  $('#resumeForm').submit(function(e){
    e.preventDefault();

    const resumeFile = $('#resumeFile')[0].files[0];
    const jobsText = $('#jobs').val().trim();

    if (!resumeFile) {
        alert("Please upload a resume file.");
        return;
    }

    if (!jobsText) {
        alert("Please enter at least one job description.");
        return;
    }

    const jobsArray = jobsText.split('\n').filter(line => line.trim() !== '');
    const formData = new FormData();

    formData.append('resumeFile', resumeFile);
    formData.append('jobs', JSON.stringify(jobsArray));
    formData.append('_token', "{{ csrf_token() }}");

    // Disable the button to prevent accidental double-submission
    const $button = $(this).find('button[type=submit]');
    $button.prop('disabled', true).text('🔄 Analyzing...');

    $.ajax({
        url: "{{ route('account.analyzeResume') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (data) {
            $('#result').removeClass('hidden');
            $('#resultText').text(data.result);
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("Something went wrong. Please try again.");
        },
        complete: function () {
            // Re-enable the button
            $button.prop('disabled', false).text('🔍 Analyze Resume');
        }
    });
});

</script>
@endpush
