<!-- Main Content - SCROLLABLE -->
    <div class="col-md-10 main-content">
        {{-- Success and Error Alerts --}}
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

        @if ($errors->any())
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: "{{ $errors->first() }}",
                    showConfirmButton: true,
                    timer: 3000
                });
            </script>
        @endif

        <div class="container">
            <div class="table-responsive">
                <table class="table table-hover" id="requestsTable">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>Request ID</th>
                            <th><i class="fas fa-folder me-1"></i>Category</th>
                            <th><i class="fas fa-tag me-1"></i>Subcategory</th>
                            <th><i class="fas fa-info-circle me-1"></i>Details</th>
                            <th><i class="fas fa-tasks me-1"></i>Status</th>
                            <th><i class="fas fa-calendar-plus me-1"></i>Date Requested</th>
                            <th><i class="fas fa-calendar-check me-1"></i>Preferred Date</th>
                            <th><i class="fas fa-cogs me-1"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                            <tr>
                                <td><span class="badge bg-secondary">REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                                <td>{{ $request->category ?? 'Wearable' }}</td>
                                <td>{{ $request->subcategory ?? $request->wearable_type }}</td>
                                <td>
                                    @if($request->category)
                                        {{ $request->quantity }} {{ $request->subcategory }}
                                        @if($request->size) (Size: {{ $request->size }}) @endif
                                    @else
                                        {{ $request->quantity }} {{ $request->wearable_type }}
                                        @if($request->size) (Size: {{ $request->size }}) @endif
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'pending' => 'bg-warning',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'fulfilled' => 'bg-info'
                                        ][$request->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        <i class="fas fa-circle me-1"></i>{{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    @if($request->urgency === 'specific' && $request->specific_date)
                                        {{ \Carbon\Carbon::parse($request->specific_date)->format('M d, Y') }}
                                    @else
                                        {{ ucfirst(str_replace('_', ' ', $request->urgency)) }}
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-info btn-sm view-request" data-id="{{ $request->id }}" data-bs-toggle="modal" data-bs-target="#requestDetailsModal{{$request->id}}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        @if($request->status === 'pending')
                                        {{-- <button class="btn btn-warning btn-sm edit-request" data-bs-toggle="modal" data-bs-target="#editRequestModal{{$request->id}}">
                                            <i class="fas fa-edit"></i>
                                        </button> --}}

                                        <button class="btn btn-danger btn-sm delete-request" data-id="{{ $request->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Request Details Modal -->
                            <div class="modal fade" id="requestDetailsModal{{$request->id}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Request Details (REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }})</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <h6><i class="fas fa-user-circle me-1"></i> Requester Information</h6>
                                                <p><strong>Name:</strong> {{ $request->full_name }}</p>
                                                <p><strong>Contact:</strong> {{ $request->contact_number }}</p>
                                                <p><strong>Address:</strong> {{ $request->address }}</p>
                                            </div>

                                            <div class="mb-3">
                                                <h6><i class="fas fa-list-alt me-1"></i> Request Details</h6>
                                                <p><strong>Category:</strong> {{ $request->category ?? 'Wearable' }}</p>
                                                <p><strong>Subcategory:</strong> {{ $request->subcategory ?? $request->wearable_type }}</p>
                                                @if($request->size)
                                                <p><strong>Size:</strong> {{ $request->size }}</p>
                                                @endif
                                                <p><strong>Quantity:</strong> {{ $request->quantity }}</p>
                                                <p><strong>Description:</strong> {{ $request->description }}</p>
                                                <p><strong>Urgency:</strong>
                                                    @if($request->urgency === 'specific' && $request->specific_date)
                                                        Specific Date: {{ \Carbon\Carbon::parse($request->specific_date)->format('M d, Y') }}
                                                    @else
                                                        {{ ucfirst(str_replace('_', ' ', $request->urgency)) }}
                                                    @endif
                                                </p>
                                            </div>

                                            <div class="mb-3">
                                                <h6><i class="fas fa-history me-1"></i> Status Information</h6>
                                                <p><strong>Status:</strong>
                                                    <span class="badge {{ $statusClass }}">
                                                        <i class="fas fa-circle me-1"></i>{{ ucfirst($request->status) }}
                                                    </span>
                                                </p>
                                                <p><strong>Date Requested:</strong> {{ $request->created_at->format('M d, Y h:i A') }}</p>
                                                @if($request->status != 'pending')
                                                <p><strong>Last Updated:</strong> {{ $request->updated_at->format('M d, Y h:i A') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Request Modal -->
                            <div class="modal fade" id="editRequestModal{{$request->id}}" tabindex="-1" aria-labelledby="editRequestModalLabel{{$request->id}}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editRequestModalLabel{{$request->id}}"><i class="fas fa-edit me-2"></i>Edit Request (REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }})</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form id="editForm{{$request->id}}" action="{{ route('requests.update', $request->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="editFullName{{$request->id}}" class="form-label"><i class="fas fa-user me-1"></i>Full Name</label>
                                                        <input type="text" class="form-control" id="editFullName{{$request->id}}" name="full_name" value="{{ $request->full_name }}" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="editContactNumber{{$request->id}}" class="form-label"><i class="fas fa-phone me-1"></i>Contact Number</label>
                                                        <input type="text" class="form-control" id="editContactNumber{{$request->id}}" name="contact_number" value="{{ $request->contact_number }}" readonly>
                                                    </div>
                                                    <div class="col-12">
                                                        <label for="editAddress{{$request->id}}" class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Address</label>
                                                        <textarea class="form-control" id="editAddress{{$request->id}}" name="address" rows="2" readonly>{{ $request->address }}</textarea>
                                                    </div>

                                                    @if($request->category == 'Wearable')
                                                    <div class="col-md-6">
                                                        <label for="editWearableType{{$request->id}}" class="form-label"><i class="fas fa-tshirt me-1"></i>Wearable Type</label>
                                                        <select class="form-select" id="editWearableType{{$request->id}}" name="wearable_type">
                                                            <option value="t-shirt" @if($request->wearable_type == 't-shirt') selected @endif>T-shirt</option>
                                                            <option value="shorts" @if($request->wearable_type == 'shorts') selected @endif>Shorts</option>
                                                            <option value="pants" @if($request->wearable_type == 'pants') selected @endif>Pants</option>
                                                            <option value="jacket" @if($request->wearable_type == 'jacket') selected @endif>Jacket</option>
                                                            <option value="shoes" @if($request->wearable_type == 'shoes') selected @endif>Shoes</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="editSize{{$request->id}}" class="form-label"><i class="fas fa-ruler-combined me-1"></i>Size</label>
                                                        <select class="form-select" id="editSize{{$request->id}}" name="size">
                                                            <option value="small" @if($request->size == 'small') selected @endif>Small</option>
                                                            <option value="medium" @if($request->size == 'medium') selected @endif>Medium</option>
                                                            <option value="large" @if($request->size == 'large') selected @endif>Large</option>
                                                            <option value="xlarge" @if($request->size == 'xlarge') selected @endif>X-Large</option>
                                                        </select>
                                                    </div>
                                                    @else
                                                    <div class="col-md-6">
                                                        <label for="editCategory{{$request->id}}" class="form-label"><i class="fas fa-list me-1"></i>Category</label>
                                                        <select class="form-select" id="editCategory{{$request->id}}" name="category" required>
                                                            <option value="Food" @if($request->category == 'Food') selected @endif>Food</option>
                                                            <option value="Medical Supplies" @if($request->category == 'Medical Supplies') selected @endif>Medical Supplies</option>
                                                            <option value="Clothing" @if($request->category == 'Clothing') selected @endif>Clothing</option>
                                                            <option value="Wearable" @if($request->category == 'Wearable') selected @endif>Wearable</option>
                                                            <option value="Other" @if($request->category == 'Other') selected @endif>Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="editSubcategory{{$request->id}}" class="form-label"><i class="fas fa-tag me-1"></i>Subcategory</label>
                                                        <input type="text" class="form-control" id="editSubcategory{{$request->id}}" name="subcategory" value="{{ $request->subcategory }}">
                                                    </div>
                                                    @endif

                                                    <div class="col-md-6">
                                                        <label for="editQuantity{{$request->id}}" class="form-label"><i class="fas fa-list-ol me-1"></i>Quantity</label>
                                                        <input type="number" class="form-control" id="editQuantity{{$request->id}}" name="quantity" value="{{ $request->quantity }}" required>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="editUrgency{{$request->id}}" class="form-label"><i class="fas fa-clock me-1"></i>Urgency</label>
                                                        <select class="form-select" id="editUrgency{{$request->id}}" name="urgency" required>
                                                            <option value="asap" @if($request->urgency == 'asap') selected @endif>ASAP</option>
                                                            <option value="within_week" @if($request->urgency == 'within_week') selected @endif>Within 1 Week</option>
                                                            <option value="within_month" @if($request->urgency == 'within_month') selected @endif>Within 1 Month</option>
                                                            <option value="flexible" @if($request->urgency == 'flexible') selected @endif>Flexible</option>
                                                            <option value="specific" @if($request->urgency == 'specific') selected @endif>Specific Date</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6" id="editSpecificDateField{{$request->id}}" style="display: {{ $request->urgency == 'specific' ? 'block' : 'none' }};">
                                                        <label for="editSpecificDate{{$request->id}}" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Specific Date</label>
                                                        <input type="date" class="form-control" id="editSpecificDate{{$request->id}}" name="specific_date" value="{{ $request->specific_date }}">
                                                    </div>

                                                    <div class="col-12">
                                                        <label for="editDescription{{$request->id}}" class="form-label"><i class="fas fa-comment-alt me-1"></i>Description</label>
                                                        <textarea class="form-control" id="editDescription{{$request->id}}" name="description" rows="3" required>{{ $request->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total Donations Summary Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white py-2">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list-alt me-2"></i>Total Donations Summary
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row justify-content-center gap-4">

                            <!-- Total Donations -->
                            <div class="col-md-3 col-10 col-sm-5">
                                <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                    style="background: #007bff;">
                                    <div class="card-body text-white d-flex flex-column justify-content-center">
                                        <i class="fas fa-heart fa-2x mb-2"></i>
                                        <h4 class="mb-1">{{ $donationscount }}</h4>
                                        <small>Total Request</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Approved -->
                            <div class="col-md-3 col-10 col-sm-5">
                                <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                    style="background: #28a745;">
                                    <div class="card-body text-white d-flex flex-column justify-content-center">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <h4 class="mb-1">{{ $acceptedreq }}</h4>
                                        <small>Approved</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected -->
                            <div class="col-md-3 col-10 col-sm-5">
                                <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                    style="background: #dc3545;">
                                    <div class="card-body text-white d-flex flex-column justify-content-center">
                                        <i class="fas fa-times-circle fa-2x mb-2"></i>
                                        <h4 class="mb-1">{{ $rejectedreq }}</h4>
                                        <small>Rejected</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Pending -->
                            <div class="col-md-3 col-10 col-sm-5">
                                <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                    style="background: #ffc107;">
                                    <div class="card-body text-dark d-flex flex-column justify-content-center">
                                        <i class="fas fa-hourglass-half fa-2x mb-2"></i>
                                        <h4 class="mb-1">{{ $pendingreq }}</h4>
                                        <small>Pending</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Matched -->
                            <div class="col-md-3 col-10 col-sm-5">
                                <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                    style="background: #17a2b8;">
                                    <div class="card-body text-white d-flex flex-column justify-content-center">
                                        <i class="fas fa-link fa-2x mb-2"></i>
                                        <h4 class="mb-1">{{ $matchedreq }}</h4>
                                        <small>Matched</small>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- row -->
                    </div> <!-- card-body -->
                </div>
            </div>
        </div>


        <!-- Analytics Charts Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white py-2">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Request Analytics
                        </h5>
                    </div>
                    <div class="card-body p-3">
                        <div class="row">
                            <!-- Status Distribution Chart -->
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-info text-white py-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-chart-pie me-1"></i>Status Distribution
                                        </h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container" style="height: 180px;">
                                            <canvas id="statusDistributionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Distribution Chart -->
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-warning text-dark py-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-chart-bar me-1"></i>Requests by Category
                                        </h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container" style="height: 180px;">
                                            <canvas id="categoryDistributionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Monthly Trends Chart -->
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-primary text-white py-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-chart-line me-1"></i>Monthly Trends
                                        </h6>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="chart-container" style="height: 180px;">
                                            <canvas id="monthlyTrendsChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
