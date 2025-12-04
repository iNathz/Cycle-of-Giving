<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('faviconlogo.png') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Admin - User Verification</title>
</head>
<style>
    .main-content {
        padding: 20px;
        min-height: 100vh;
    }

    /* Status badges */
    .badge-pending { background-color: #ffc107; color: #000; }
    .badge-verified { background-color: #28a745; color: #fff; }
    .badge-rejected { background-color: #dc3545; color: #fff; }

    .verification-btn {
        padding: 6px 12px;
        font-size: 0.875rem;
        margin: 2px;
    }

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>
<body>
@php
use Illuminate\Support\Str;
use Carbon\Carbon;
@endphp

    <section>
        <div class="container-fluid">
            <div class="row">
                @include('admin.sidebar')

                <div class="col-md-10 main-content">
                    @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: '{{ session('success') }}',
                            showConfirmButton: true,
                            timer: 3000
                        });
                    </script>
                    @endif

                    <h2 class="mb-4">User Verification & Validation</h2>

                    <div class="table-responsive mt-2">
                        <table class="table table-bordered" id="verificationTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Valid ID</th>
                                    <th>Certificate</th>
                                    <th>Verification Status</th>
                                    <th>Registration Attempts</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>
                                            @if($user->image)
                                                <img src="{{ asset('storage/' . $user->image) }}" alt="User Image" style="width: 50px; height: 50px; border-radius: 50%;">
                                            @else
                                                <img src="{{ asset('assets/logo.jpg') }}" alt="Default Image" style="width: 50px; height: 50px; border-radius: 50%;">
                                            @endif
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($user->role) }}</span>
                                        </td>
                                        <td>
                                            @if($user->valid_id)
                                                <button class="btn btn-sm btn-outline-primary view-document" 
                                                        data-document="{{ asset('storage/' . $user->valid_id) }}"
                                                        data-type="Valid ID - {{ $user->valid_id_type }}">
                                                    <i class="fas fa-id-card"></i> View ID
                                                </button>
                                            @else
                                                <span class="text-muted">No ID</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->certificate)
                                                <button class="btn btn-sm btn-outline-primary view-document" 
                                                        data-document="{{ asset('storage/' . $user->certificate) }}"
                                                        data-type="{{ $user->role === 'donor' ? 'Business Document' : 'Indigency Certificate' }}">
                                                    <i class="fas fa-file-certificate"></i> View Certificate
                                                </button>
                                            @else
                                                <span class="text-muted">No Certificate</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->verification_status === 'pending')
                                                <span class="badge badge-pending">Pending Review</span>
                                            @elseif($user->verification_status === 'verified')
                                                <span class="badge badge-verified">Verified</span>
                                                @if($user->verified_at)
                                                    {{-- FIX: Use Carbon to parse the date --}}
                                                    <br><small>{{ Carbon::parse($user->verified_at)->format('M d, Y') }}</small>
                                                @endif
                                            @elseif($user->verification_status === 'rejected')
                                                <span class="badge badge-rejected">Rejected</span>
                                                @if($user->rejection_reason)
                                                    <br><small class="text-danger">{{ Str::limit($user->rejection_reason, 30) }}</small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $user->registration_attempts }}</span>
                                        </td>
                                        <td>
                                            @if($user->verification_status === 'pending')
                                                <div class="btn-group-vertical">
                                                    <form action="{{ route('admin.verify.user', $user->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-success btn-sm verification-btn" 
                                                                onclick="return confirm('Verify this user?')">
                                                            <i class="fas fa-check"></i> Verify
                                                        </button>
                                                    </form>
                                                    
                                                    <button type="button" class="btn btn-danger btn-sm verification-btn reject-user" 
                                                            data-user-id="{{ $user->id }}"
                                                            data-user-name="{{ $user->name }}">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </div>
                                            @elseif($user->verification_status === 'rejected')
                                                <div class="btn-group-vertical">
                                                    <form action="{{ route('admin.verify.user', $user->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-success btn-sm verification-btn">
                                                            <i class="fas fa-check"></i> Verify
                                                        </button>
                                                    </form>
                                                    
                                                    <button class="btn btn-info btn-sm verification-btn view-rejection" 
                                                            data-reason="{{ $user->rejection_reason }}"
                                                            {{-- FIX: Use Carbon to parse the date --}}
                                                            data-rejected-at="{{ $user->rejected_at ? Carbon::parse($user->rejected_at)->format('M d, Y h:i A') : 'N/A' }}">
                                                        <i class="fas fa-eye"></i> View Reason
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-muted">Verified User</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rejection Reason Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject User Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectionForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>You are rejecting <strong id="rejectUserName"></strong>'s registration.</p>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection *</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" 
                                      placeholder="Please specify the reason for rejection (e.g., Blurry ID, Invalid document, Missing information, etc.)" required></textarea>
                            <div class="form-text">
                                This reason will be shown to the user when they try to login or register again.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Rejection Reason Modal -->
    <div class="modal fade" id="viewRejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rejection Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Rejected on:</strong> <span id="rejectedDate"></span></p>
                    <p><strong>Reason for rejection:</strong></p>
                    <div class="alert alert-danger">
                        <span id="rejectionReasonText"></span>
                    </div>
                    <p class="text-muted"><small>The user can register again with corrected documents.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Preview Modal -->
    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <iframe id="documentViewer" src="" width="100%" height="500px" style="border: none;"></iframe>
                    <img id="documentImage" src="" alt="Document" style="max-width: 100%; max-height: 500px; display: none;">
                </div>
                <div class="modal-footer">
                    <a id="downloadDocument" href="#" class="btn btn-success" download>
                        <i class="fas fa-download"></i> Download
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#verificationTable').DataTable({
                "pageLength": 10,
                "order": [[6, 'asc']] // Sort by verification status
            });

            // Reject user functionality
            $('.reject-user').click(function() {
                const userId = $(this).data('user-id');
                const userName = $(this).data('user-name');
                
                $('#rejectUserName').text(userName);
                $('#rejectionForm').attr('action', '/admin/users/' + userId + '/reject');
                $('#rejectionModal').modal('show');
            });

            // View rejection reason
            $('.view-rejection').click(function() {
                const reason = $(this).data('reason');
                const rejectedAt = $(this).data('rejected-at');
                
                $('#rejectionReasonText').text(reason || 'No reason provided');
                $('#rejectedDate').text(rejectedAt);
                $('#viewRejectionModal').modal('show');
            });

            // Document preview
            $('.view-document').click(function() {
                const documentSrc = $(this).data('document');
                const documentType = $(this).data('type');
                
                $('#documentModalTitle').text(documentType);
                $('#downloadDocument').attr('href', documentSrc);
                
                if (documentSrc.toLowerCase().endsWith('.pdf')) {
                    $('#documentViewer').show().attr('src', documentSrc);
                    $('#documentImage').hide();
                } else {
                    $('#documentImage').show().attr('src', documentSrc);
                    $('#documentViewer').hide();
                }
                
                $('#documentModal').modal('show');
            });
        });
    </script>
</body>
</html>