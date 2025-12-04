<!DOCTYPE html>
<html lang="en">
@include('admin.header')
<head>
    <style>
        .table th {
            background-color: #2e8b57;
            color: white;
            font-weight: 600;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(46, 139, 87, 0.1);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.85rem;
        }

        .status-approved {
            background-color: #28a745;
            color: #fff;
        }

        .status-pending {
            background-color: #ffc107;
            color: #000;
        }

        .quantity-low {
            color: #dc3545;
            font-weight: bold;
        }

        .quantity-good {
            color: #28a745;
            font-weight: bold;
        }

        .editable-quantity {
            cursor: pointer;
            border-bottom: 1px dashed #007bff;
            padding: 2px 5px;
            border-radius: 3px;
            transition: background-color 0.2s;
        }

        .editable-quantity:hover {
            background-color: #f8f9fa;
        }

        .quantity-input {
            width: 80px;
            display: inline-block;
        }

        .adjust-quantity-btn {
            font-size: 0.75rem;
            padding: 2px 8px;
        }

        .adjustment-reason {
            font-size: 0.7rem;
            color: #6c757d;
            display: block;
        }
    </style>
</head>
<body>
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

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3><i class="fas fa-boxes"></i> Inventory Management</h3>
                        <div class="badge bg-primary p-2">
                            Total Items: {{ $donations->sum('available_quantity') }}
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Inventory Review Required:</strong> Click on quantity numbers to adjust after physical verification. Use "Adjust Quantity" for damaged or missing items.
                    </div>

                    <div class="table-responsive mt-2">
                        <table class="table table-bordered table-hover" id="inventoryTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Donor Name</th>
                                    <th>Contact</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Size</th>
                                    <th>Available Qty</th>
                                    <th>Original Qty</th>
                                    <th>Condition</th>
                                    <th>Location</th>
                                    <th>Available Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($donations as $donation)
                                <tr data-donation-id="{{ $donation->id }}">
                                    <td>
                                        <strong>{{ $donation->full_name }}</strong>
                                        @if($donation->donation_photo)
                                            @php
                                                $photos = json_decode($donation->donation_photo);
                                            @endphp
                                            @foreach(array_slice($photos, 0, 2) as $photo)
                                                <img src="{{ asset('storage/' . $photo) }}" width="50" height="50" class="img-thumbnail me-1">
                                            @endforeach
                                            @if(count($photos) > 2)
                                                <span class="badge bg-secondary">+{{ count($photos) - 2 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">No photo</span>
                                        @endif
                                    </td>
                                    <td>{{ $donation->contact_number }}</td>
                                    <td>{{ ucfirst($donation->category) }}</td>
                                    <td>{{ ucfirst($donation->subcategory) }}</td>
                                    <td>{{ $donation->size ?? 'N/A' }}</td>
                                    <td>
                                        <span class="editable-quantity {{ $donation->available_quantity <= 5 ? 'quantity-low' : 'quantity-good' }}"
                                              data-current-quantity="{{ $donation->available_quantity }}"
                                              data-original-quantity="{{ $donation->quantity }}"
                                              data-donation-id="{{ $donation->id }}">
                                            {{ $donation->available_quantity }}
                                        </span>
                                        @if($donation->adjustment_reason)
                                            <small class="adjustment-reason">Reason: {{ $donation->adjustment_reason }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $donation->quantity }}</td>
                                    <td>{{ $donation->condition ?? 'N/A' }}</td>
                                    <td>{{ $donation->location }}</td>
                                    <td>{{ \Carbon\Carbon::parse($donation->available_date)->format('M j, Y') }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $donation->status }}">
                                            {{ ucfirst($donation->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm adjust-quantity-btn"
                                                data-donation-id="{{ $donation->id }}"
                                                data-donor-name="{{ $donation->full_name }}"
                                                data-donor-email="{{ $donation->user->email ?? 'N/A' }}"
                                                data-donor-user-id="{{ $donation->user_id }}"
                                                data-item-name="{{ $donation->subcategory }}"
                                                data-current-quantity="{{ $donation->available_quantity }}">
                                            <i class="fas fa-exchange-alt"></i> Adjust Quantity
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Photo View Modal -->
                    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="photoModalLabel">Donation Photo</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img id="donationPhoto" src="" alt="Donation Photo" class="img-fluid" style="max-height: 70vh;">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity Adjustment Modal -->
                    <div class="modal fade" id="quantityAdjustModal" tabindex="-1" aria-labelledby="quantityAdjustModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="quantityAdjustModalLabel">Adjust Item Quantity</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="quantityAdjustForm" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="donation_id" id="adjust_donation_id">
                                        <input type="hidden" name="user_id" id="adjust_user_id">
                                        <div class="mb-3">
                                            <label class="form-label">Donor</label>
                                            <input type="text" class="form-control" id="adjust_donor_name" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Item</label>
                                            <input type="text" class="form-control" id="adjust_item_name" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Current Available Quantity</label>
                                            <input type="text" class="form-control" id="adjust_current_quantity" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">New Available Quantity</label>
                                            <input type="number" class="form-control" name="new_quantity" id="new_quantity"
                                                   min="0" required>
                                            <small class="form-text text-muted">Set the actual quantity after physical verification</small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Adjustment Reason</label>
                                            <select class="form-control" name="adjustment_reason" required>
                                                <option value="">Select Reason</option>
                                                <option value="damaged_items">Damaged Items Found</option>
                                                <option value="missing_items">Missing Items</option>
                                                <option value="quality_control">Quality Control Rejection</option>
                                                <option value="incorrect_count">Incorrect Initial Count</option>
                                                <option value="expired_items">Expired Items</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Additional Notes</label>
                                            <textarea class="form-control" name="adjustment_notes" rows="2"
                                                      placeholder="Any additional details about the adjustment..."></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="send_notification" id="send_notification" checked>
                                                <label class="form-check-label" for="send_notification">
                                                    Send notification to donor about quantity adjustment
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-warning">Update Quantity</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#inventoryTable').DataTable({
            "pageLength": 10,
            "order": [[5, "desc"]], // Sort by available quantity descending
            "responsive": true,
            "autoWidth": false,
            "language": {
                "search": "Filter:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "paginate": {
                    "previous": "←",
                    "next": "→"
                }
            }
        });

        // View photo functionality
        $('.view-photo').click(function(e) {
            e.preventDefault();
            const photoUrl = $(this).data('photo');
            $('#donationPhoto').attr('src', photoUrl);
            $('#photoModal').modal('show');
        });

        // Simple quantity edit (inline)
        $('.editable-quantity').click(function() {
            const $span = $(this);
            const currentQty = $span.data('current-quantity');
            const donationId = $span.data('donation-id');
            const originalQty = $span.data('original-quantity');

            const $input = $('<input>', {
                type: 'number',
                class: 'form-control form-control-sm quantity-input',
                value: currentQty,
                min: 0,
                max: originalQty
            });

            $span.hide().after($input);
            $input.focus();

            function saveQuantity(newQty) {
                if (newQty === currentQty) {
                    $input.remove();
                    $span.show();
                    return;
                }

                Swal.fire({
                    title: 'Update Quantity?',
                    html: `Update available quantity from <strong>${currentQty}</strong> to <strong>${newQty}</strong>?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Update',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("admin.inventory.update-quantity") }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                donation_id: donationId,
                                available_quantity: newQty,
                                adjustment_reason: 'quick_adjustment',
                                adjustment_notes: 'Quick adjustment via inline edit',
                                send_notification: false // Don't send notification for quick edits
                            },
                            success: function(response) {
                                $span.data('current-quantity', newQty);
                                $span.text(newQty);
                                $span.removeClass('quantity-low quantity-good')
                                     .addClass(newQty <= 5 ? 'quantity-low' : 'quantity-good');

                                // Update the action button data
                                $span.closest('tr').find('.adjust-quantity-btn').data('current-quantity', newQty);

                                Swal.fire('Success!', 'Quantity updated successfully', 'success');
                            },
                            error: function(xhr) {
                                Swal.fire('Error!', 'Failed to update quantity', 'error');
                            },
                            complete: function() {
                                $input.remove();
                                $span.show();
                            }
                        });
                    } else {
                        $input.remove();
                        $span.show();
                    }
                });
            }

            $input.on('blur', function() {
                saveQuantity(parseInt($(this).val()) || 0);
            });

            $input.on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    saveQuantity(parseInt($(this).val()) || 0);
                }
            });
        });

        // Quantity adjustment modal
        $('.adjust-quantity-btn').click(function() {
            const donationId = $(this).data('donation-id');
            const donorName = $(this).data('donor-name');
            const donorEmail = $(this).data('donor-email');
            const donorUserId = $(this).data('donor-user-id');
            const itemName = $(this).data('item-name');
            const currentQty = $(this).data('current-quantity');

            $('#adjust_donation_id').val(donationId);
            $('#adjust_user_id').val(donorUserId);
            $('#adjust_donor_name').val(donorName);
            $('#adjust_item_name').val(itemName);
            $('#adjust_current_quantity').val(currentQty);
            $('#new_quantity').val(currentQty);
            $('#new_quantity').focus();

            $('#quantityAdjustModal').modal('show');
        });

        // Quantity adjustment form submission
        $('#quantityAdjustForm').submit(function(e) {
            e.preventDefault();

            const formData = $(this).serialize();
            const submitBtn = $(this).find('button[type="submit"]');
            const newQty = parseInt($('#new_quantity').val());
            const currentQty = parseInt($('#adjust_current_quantity').val());

            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

            $.ajax({
                url: '{{ route("admin.inventory.update-quantity") }}',
                method: 'POST',
                data: formData,
                success: function(response) {
                    let successMessage = `Quantity adjusted from <strong>${currentQty}</strong> to <strong>${newQty}</strong>`;

                    if (response.notification_sent) {
                        successMessage += '<br><small class="text-success"><i class="fas fa-bell"></i> Notification sent to donor</small>';
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Quantity Updated!',
                        html: successMessage,
                        showConfirmButton: true,
                        timer: 4000
                    });

                    $('#quantityAdjustModal').modal('hide');
                    location.reload(); // Reload to reflect changes
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to update quantity';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire('Error!', errorMessage, 'error');
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('Update Quantity');
                }
            });
        });

        // Analytics
        const totalItems = {{ $donations->sum('available_quantity') }};
        const totalDonations = {{ $donations->count() }};
        const lowStock = {{ $donations->where('available_quantity', '<=', 5)->count() }};

        console.log(`Inventory Summary:
        - Total Donations: ${totalDonations}
        - Total Items Available: ${totalItems}
        - Low Stock Items (≤5): ${lowStock}
        `);
    });
    </script>
</body>
</html>
