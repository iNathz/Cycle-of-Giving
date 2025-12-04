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
                <table class="table table-hover" id="donationsTable">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-folder me-1"></i>Category</th>
                            <th><i class="fas fa-tag me-1"></i>Subcategory</th>
                            <th><i class="fas fa-info-circle me-1"></i>Details</th>
                            <th class="text-center"><i class="fas fa-image me-1"></i>Photo</th>
                            <th><i class="fas fa-status me-1"></i>Status</th>
                            <th><i class="fas fa-calendar-plus me-1"></i>Date Posted</th>
                            <th><i class="fas fa-calendar-check me-1"></i>Available Date</th>
                            <th><i class="fas fa-cogs me-1"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $donation)
                        <tr>
                            <td><span class="badge bg-secondary">DON-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                            <td>{{ $donation->category ?? 'Wearable' }}</td>
                            <td>{{ $donation->category == 'Wearable' ? ($donation->wearable_type ?? 'N/A') : ($donation->subcategory ?? 'N/A') }}</td>
                            <td>
                                @if($donation->category)
                                    {{ $donation->quantity }} {{ $donation->wearable_type }}
                                    @if($donation->size) (Size: {{ $donation->size }}) @endif
                                @else
                                    {{ $donation->quantity }} {{ $donation->wearable_type }}
                                    @if($donation->size) (Size: {{ $donation->size }}) @endif
                                @endif
                            </td>
                            <td class="text-center">
                                @if($donation->donation_photo)
                                    @php
                                        $photos = is_array($donation->donation_photo)
                                                    ? $donation->donation_photo
                                                    : json_decode($donation->donation_photo, true) ?? [$donation->donation_photo];
                                    @endphp
                                    <div class="d-flex justify-content-center">
                                        <a href="#" class="view-photo" data-photos='@json($photos)'>
                                            <img src="{{ asset('storage/' . $photos[0]) }}" class="img-thumbnail mx-auto" style="width: 80px; height: 80px; object-fit: cover;" alt="Donation Photo">
                                        </a>
                                    </div>
                                @else
                                    <span class="badge bg-secondary">No Photo</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'bg-warning',
                                        'approved' => 'bg-success',
                                        'claimed' => 'bg-info',
                                        'expired' => 'bg-secondary'
                                    ][$donation->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $statusClass }}">
                                    <i class="fas fa-circle me-1"></i>{{ ucfirst($donation->status) }}
                                </span>
                            </td>
                            <td>{{ $donation->created_at->format('M d, Y') }}</td>
                            <td>{{ $donation->available_date ? \Carbon\Carbon::parse($donation->available_date)->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-info btn-sm view-donation" data-bs-toggle="modal" data-bs-target="#donationDetailsModal{{$donation->id}}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($donation->status === 'pending')
                                    {{-- <button class="btn btn-warning btn-sm edit-donation" data-bs-toggle="modal" data-bs-target="#editDonationModal{{$donation->id}}">
                                        <i class="fas fa-edit"></i>
                                    </button> --}}
                                    <button class="btn btn-danger btn-sm delete-donation" data-id="{{ $donation->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="donationDetailsModal{{$donation->id}}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Donation Details (DON-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }})</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {{-- Photo Display Section --}}
                                        @if($donation->donation_photo)
                                        @php
                                            $photos = is_array($donation->donation_photo)
                                                        ? $donation->donation_photo
                                                        : json_decode($donation->donation_photo, true) ?? [$donation->donation_photo];
                                        @endphp
                                        <div class="mb-3 text-center">
                                            <h6><i class="fas fa-image me-1"></i> Donation Photos</h6>
                                            <div class="row justify-content-center">
                                                @foreach($photos as $index => $photo)
                                                <div class="col-md-4 mb-3 text-center">
                                                    <a href="#" class="view-photo" data-photos='@json($photos)'>
                                                        <img src="{{ asset('storage/' . $photo) }}" class="img-fluid rounded mx-auto d-block" alt="Donation Image" style="max-height: 200px; object-fit: cover;">
                                                    </a>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @else
                                        <div class="alert alert-info text-center">
                                            <i class="fas fa-exclamation-circle me-1"></i> No photo available for this donation.
                                        </div>
                                        @endif

                                        <div class="mb-3">
                                            <h6><i class="fas fa-user-circle me-1"></i> Donor Information</h6>
                                            <p><strong>Name:</strong> {{ $donation->user->name }}</p>
                                            <p><strong>Contact:</strong> {{ $donation->user->contact }}</p>
                                            <p><strong>Location:</strong> {{ $donation->location }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <h6><i class="fas fa-list-alt me-1"></i> Donation Details</h6>
                                            <p><strong>Category:</strong> {{ $donation->category ?? 'Wearable' }}</p>
                                            <p><strong>Subcategory:</strong> {{ $donation->subcategory ?? $donation->wearable_type }}</p>
                                            @if($donation->size)
                                            <p><strong>Size:</strong> {{ $donation->size }}</p>
                                            @endif
                                            <p><strong>Quantity:</strong> {{ $donation->quantity }}</p>
                                            @if($donation->condition)
                                            <p><strong>Condition:</strong> {{ $donation->condition }}</p>
                                            @endif
                                            <p><strong>Notes:</strong> {{ $donation->notes ?? 'None' }}</p>
                                            <p><strong>Available Date:</strong> {{ $donation->available_date ? \Carbon\Carbon::parse($donation->available_date)->format('M d, Y') : 'Not specified' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <h6><i class="fas fa-history me-1"></i> Status Information</h6>
                                            <p><strong>Status:</strong>
                                                <span class="badge {{ $statusClass }}">
                                                    <i class="fas fa-circle me-1"></i>{{ ucfirst($donation->status) }}
                                                </span>
                                            </p>
                                            <p><strong>Date Posted:</strong> {{ $donation->created_at->format('M d, Y h:i A') }}</p>
                                            @if($donation->status != 'pending')
                                            <p><strong>Last Updated:</strong> {{ $donation->updated_at->format('M d, Y h:i A') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="editDonationModal{{$donation->id}}" tabindex="-1" aria-labelledby="editDonationModalLabel{{$donation->id}}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editDonationModalLabel{{$donation->id}}"><i class="fas fa-edit me-2"></i>Edit Donation (DON-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }})</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form id="editForm{{$donation->id}}" action="{{ route('donations.update', $donation->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                @if($donation->category == 'Wearable')
                                                <div class="col-md-6">
                                                    <label for="editWearableType{{$donation->id}}" class="form-label"><i class="fas fa-tshirt me-1"></i>Wearable Type</label>
                                                    <select class="form-select" id="editWearableType{{$donation->id}}" name="wearable_type">
                                                        <option value="Shirt" @if($donation->wearable_type == 'Shirt') selected @endif>Shirt</option>
                                                        <option value="Pants" @if($donation->wearable_type == 'Pants') selected @endif>Pants</option>
                                                        <option value="Jacket" @if($donation->wearable_type == 'Jacket') selected @endif>Jacket</option>
                                                        <option value="Shoes" @if($donation->wearable_type == 'Shoes') selected @endif>Shoes</option>
                                                        <option value="Underwear" @if($donation->wearable_type == 'Underwear') selected @endif>Underwear</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editSize{{$donation->id}}" class="form-label"><i class="fas fa-ruler-combined me-1"></i>Size</label>
                                                    <select class="form-select" id="editSize{{$donation->id}}" name="size">
                                                        {{-- Options will be populated by JS --}}
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editQuantity{{$donation->id}}" class="form-label"><i class="fas fa-list-ol me-1"></i>Quantity</label>
                                                    <input type="number" class="form-control" id="editQuantity{{$donation->id}}" name="quantity" value="{{ $donation->quantity }}">
                                                </div>
                                                @else
                                                <div class="col-md-6">
                                                    <label for="editSubcategory{{$donation->id}}" class="form-label"><i class="fas fa-tag me-1"></i>Subcategory</label>
                                                    <input type="text" class="form-control" id="editSubcategory{{$donation->id}}" name="subcategory" value="{{ $donation->subcategory }}" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editQuantity{{$donation->id}}" class="form-label"><i class="fas fa-list-ol me-1"></i>Quantity</label>
                                                    <input type="number" class="form-control" id="editQuantity{{$donation->id}}" name="quantity" value="{{ $donation->quantity }}">
                                                </div>
                                                <div class="col-12">
                                                    <label for="editSpecificItems{{$donation->id}}" class="form-label"><i class="fas fa-list me-1"></i>Specific Items</label>
                                                    <input type="text" class="form-control" id="editSpecificItems{{$donation->id}}" name="specific_items" value="{{ $donation->specific_items }}">
                                                </div>
                                                @endif

                                                <div class="col-md-6">
                                                    <label for="editCondition{{$donation->id}}" class="form-label"><i class="fas fa-star me-1"></i>Condition</label>
                                                    <select class="form-select" id="editCondition{{$donation->id}}" name="condition" required>
                                                        <option value="Gently Used" @if($donation->condition == 'Gently Used') selected @endif>Gently Used</option>
                                                        <option value="New" @if($donation->condition == 'New') selected @endif>New</option>
                                                        <option value="Needs minor repair" @if($donation->condition == 'Needs minor repair') selected @endif>Needs minor repair</option>
                                                    </select>
                                                </div>

                                                @if($donation->category == 'Food' || $donation->category == 'Medical')
                                                <div class="col-md-6">
                                                    <label for="editExpirationDate{{$donation->id}}" class="form-label"><i class="fas fa-calendar-times me-1"></i>Expiration Date</label>
                                                    <input type="date" class="form-control" id="editExpirationDate{{$donation->id}}" name="expiration_date" value="{{ $donation->expiration_date }}">
                                                </div>
                                                @endif

                                                <div class="col-md-6">
                                                    <label for="editLocation{{$donation->id}}" class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Location</label>
                                                    <input type="text" class="form-control" id="editLocation{{$donation->id}}" name="location" value="{{ $donation->location }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editAvailableDate{{$donation->id}}" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Available Date</label>
                                                    <input type="date" class="form-control" id="editAvailableDate{{$donation->id}}" name="available_date" value="{{ $donation->available_date }}">
                                                </div>
                                                <div class="col-12">
                                                    <label for="editNotes{{$donation->id}}" class="form-label"><i class="fas fa-sticky-note me-1"></i>Notes</label>
                                                    <textarea class="form-control" id="editNotes{{$donation->id}}" name="notes">{{ $donation->notes }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label for="editPhotos{{$donation->id}}" class="form-label"><i class="fas fa-images me-1"></i>Update Photos</label>
                                                    <input type="file" class="form-control" id="editPhotos{{$donation->id}}" name="donation_photos[]" multiple>
                                                    <small class="text-muted">Select new photos to replace existing ones</small>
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
                        <div class="col-md-2 col-10 col-sm-5">
                            <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                style="background: #007bff;">
                                <div class="card-body text-white d-flex flex-column justify-content-center">
                                    <i class="fas fa-heart fa-2x mb-2"></i>
                                    <h4 class="mb-1">{{ $donationscount }}</h4>
                                    <small>Total Donations</small>
                                </div>
                            </div>
                        </div>

                        <!-- Approved -->
                        <div class="col-md-2 col-10 col-sm-5">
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
                        <div class="col-md-2 col-10 col-sm-5">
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
                        <div class="col-md-2 col-10 col-sm-5">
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
                        <div class="col-md-2 col-10 col-sm-5">
                            <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                style="background: #17a2b8;">
                                <div class="card-body text-white d-flex flex-column justify-content-center">
                                    <i class="fas fa-link fa-2x mb-2"></i>
                                    <h4 class="mb-1">{{ $matchedreq }}</h4>
                                    <small>Matched</small>
                                </div>
                            </div>
                        </div>

                        <!-- Successful Matches -->
                        <div class="col-md-2 col-10 col-sm-5">
                            <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                style="background: #198754;">
                                <div class="card-body text-white d-flex flex-column justify-content-center">
                                    <i class="fas fa-handshake fa-2x mb-2"></i>
                                    <h4 class="mb-1">{{ $totalMatchedDonations }}</h4>
                                    <small>Successful Matches</small>
                                </div>
                            </div>
                        </div>

                        <!-- Items Given -->
                        <div class="col-md-2 col-10 col-sm-5">
                            <div class="card border-0 rounded-4 text-center shadow-sm summary-card h-100 p-2"
                                style="background: #6c757d;">
                                <div class="card-body text-white d-flex flex-column justify-content-center">
                                    <i class="fas fa-box-open fa-2x mb-2"></i>
                                    <h4 class="mb-1">{{ $totalAllocatedQuantity }}</h4>
                                    <small>Items Given</small>
                                </div>
                            </div>
                        </div>

                    </div> <!-- end row -->
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div>
    </div>


        <!-- Analytics Charts Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white py-2">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Donation Analytics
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
                                            <i class="fas fa-chart-bar me-1"></i>Donations by Category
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
</div>
