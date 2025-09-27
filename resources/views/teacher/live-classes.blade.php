@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Live Classes</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleClassModal">
                        <i class="fas fa-plus"></i> Schedule New Class
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="classesTable">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Course</th>
                                    <th>Date & Time</th>
                                    <th>Duration</th>
                                    <th>Students</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Classes will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Schedule Class Modal -->
<div class="modal fade" id="scheduleClassModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule Live Class</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="scheduleClassForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Class Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Course</label>
                                <select class="form-select" name="course_id" required>
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Time</label>
                                <input type="time" class="form-control" name="time" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" class="form-control" name="duration" value="60" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadClasses();
    loadCourses();

    $('#scheduleClassForm').on('submit', function(e) {
        e.preventDefault();
        scheduleClass();
    });
});

function loadClasses() {
    $.get('/api/teacher/live-classes', function(data) {
        let tbody = $('#classesTable tbody');
        tbody.empty();
        
        data.forEach(function(cls) {
            let statusBadge = cls.status === 'scheduled' ? 'bg-warning' : 
                             cls.status === 'live' ? 'bg-success' : 'bg-secondary';
            
            tbody.append(`
                <tr>
                    <td>${cls.title}</td>
                    <td>${cls.course.title}</td>
                    <td>${new Date(cls.scheduled_at).toLocaleString()}</td>
                    <td>${cls.duration} min</td>
                    <td>${cls.students_count || 0}</td>
                    <td><span class="badge ${statusBadge}">${cls.status}</span></td>
                    <td>
                        ${cls.status === 'scheduled' ? 
                            `<a href="${cls.start_url}" class="btn btn-sm btn-success" target="_blank">Start Class</a>` : 
                            `<a href="${cls.join_url}" class="btn btn-sm btn-primary" target="_blank">Join Class</a>`
                        }
                        <button class="btn btn-sm btn-danger" onclick="deleteClass(${cls.id})">Delete</button>
                    </td>
                </tr>
            `);
        });
    });
}

function loadCourses() {
    $.get('/api/teacher/courses', function(data) {
        let select = $('select[name="course_id"]');
        select.empty().append('<option value="">Select Course</option>');
        
        data.forEach(function(course) {
            select.append(`<option value="${course.id}">${course.title}</option>`);
        });
    });
}

function scheduleClass() {
    let formData = $('#scheduleClassForm').serialize();
    
    $.post('/api/teacher/live-classes', formData, function(response) {
        $('#scheduleClassModal').modal('hide');
        $('#scheduleClassForm')[0].reset();
        loadClasses();
        alert('Class scheduled successfully!');
    }).fail(function() {
        alert('Error scheduling class');
    });
}

function deleteClass(id) {
    if(confirm('Are you sure you want to delete this class?')) {
        $.ajax({
            url: `/api/teacher/live-classes/${id}`,
            method: 'DELETE',
            success: function() {
                loadClasses();
                alert('Class deleted successfully!');
            }
        });
    }
}
</script>
@endsection