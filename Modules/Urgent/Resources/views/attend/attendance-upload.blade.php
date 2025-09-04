<!-- resources/views/attendance-upload.blade.php -->
@extends('layouts.main')
@section('pageContent')

@endsection

@section('addCustomScripts')
    <script>
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = document.getElementById('submitBtn');
            const resultDiv = document.getElementById('resultMessage');

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status"></span>
        Processing...
    `;

            fetch("{{ route('attendance.process') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        resultDiv.innerHTML = `
                <div class="alert alert-success">
                    ${data.message}
                    <a href="${data.redirect}" class="btn btn-success btn-sm mt-2">
                        View Attendance Data
                    </a>
                </div>
            `;
                    } else {
                        throw new Error(data.message);
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `
            <div class="alert alert-danger">
                ${error.message}
            </div>
        `;
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Process File';
                });
        });
    </script>

@endsection