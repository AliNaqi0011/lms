@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">My Live Classes</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Upcoming Classes</h5>
                                    <h2 id="upcomingCount">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Live Now</h5>
                                    <h2 id="liveCount">0</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-secondary text-white">
                                <div class="card-body">
                                    <h5>Completed</h5>
                                    <h2 id="completedCount">0</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped" id="classesTable">
                            <thead>
                                <tr>
                                    <th>Class Title</th>
                                    <th>Course</th>
                                    <th>Teacher</th>
                                    <th>Date & Time</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Action</th>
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

<!-- Class Details Modal -->
<div class="modal fade" id="classDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Class Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="classDetailsContent">
                <!-- Class details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="joinClassBtn" class="btn btn-primary" target="_blank">Join Class</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadClasses();
    setInterval(loadClasses, 30000); // Refresh every 30 seconds
});

function loadClasses() {
    $.get('/api/student/live-classes', function(data) {
        let tbody = $('#classesTable tbody');
        tbody.empty();
        
        let upcoming = 0, live = 0, completed = 0;
        
        data.forEach(function(cls) {
            let statusBadge, actionBtn;
            let now = new Date();
            let classTime = new Date(cls.scheduled_at);
            let endTime = new Date(classTime.getTime() + (cls.duration * 60000));
            
            if (now < classTime) {
                statusBadge = 'bg-warning';
                cls.status = 'upcoming';
                upcoming++;
                actionBtn = `<button class="btn btn-sm btn-info" onclick="showClassDetails(${cls.id})">View Details</button>`;
            } else if (now >= classTime && now <= endTime) {
                statusBadge = 'bg-success';
                cls.status = 'live';
                live++;
                actionBtn = `<a href="${cls.join_url}" class="btn btn-sm btn-success" target="_blank">Join Now</a>`;
            } else {
                statusBadge = 'bg-secondary';
                cls.status = 'completed';
                completed++;
                actionBtn = `<span class="text-muted">Ended</span>`;
            }
            
            tbody.append(`
                <tr>
                    <td>${cls.title}</td>
                    <td>${cls.course.title}</td>
                    <td>${cls.teacher.name}</td>
                    <td>${classTime.toLocaleString()}</td>
                    <td>${cls.duration} min</td>
                    <td><span class="badge ${statusBadge}">${cls.status}</span></td>
                    <td>${actionBtn}</td>
                </tr>
            `);
        });
        
        $('#upcomingCount').text(upcoming);
        $('#liveCount').text(live);
        $('#completedCount').text(completed);
    });
}

function showClassDetails(classId) {
    $.get(`/api/student/live-classes/${classId}`, function(cls) {
        let content = `
            <div class="mb-3">
                <strong>Title:</strong> ${cls.title}
            </div>
            <div class="mb-3">
                <strong>Course:</strong> ${cls.course.title}
            </div>
            <div class="mb-3">
                <strong>Teacher:</strong> ${cls.teacher.name}
            </div>
            <div class="mb-3">
                <strong>Date & Time:</strong> ${new Date(cls.scheduled_at).toLocaleString()}
            </div>
            <div class="mb-3">
                <strong>Duration:</strong> ${cls.duration} minutes
            </div>
            ${cls.description ? `<div class="mb-3"><strong>Description:</strong><br>${cls.description}</div>` : ''}
        `;
        
        $('#classDetailsContent').html(content);
        $('#joinClassBtn').attr('href', cls.join_url);
        $('#classDetailsModal').modal('show');
    });
}
</script>
@endsection