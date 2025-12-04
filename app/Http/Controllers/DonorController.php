<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonationModel;
use App\Models\Donation;
use App\Models\CustomNotification;
use Illuminate\Support\Facades\Mail; // make sure this is on top



class DonorController extends Controller
{

public function updateStatus(Request $request, Donation $donation)
{
    $validated = $request->validate([
        'status' => 'required|in:pending,approved,rejected,claimed'
    ]);

    $oldStatus = $donation->status;
    $donation->update(['status' => $request->status]);

    // Send notification for approved or rejected status
    if ($request->status === 'approved' || $request->status === 'rejected') {
        $statusTitle = ucfirst($request->status);
        
        CustomNotification::create([
            'user_id' => $donation->user_id,
            'title' => "Donation {$statusTitle}",
            'message' => 'Your donation "' . $donation->category . '" has been ' . $request->status . ' by the admin.',
        ]);
    }

    // Optional: You can also add notifications for other status changes
    if ($request->status === 'claimed') {
        CustomNotification::create([
            'user_id' => $donation->user_id,
            'title' => 'Donation Claimed',
            'message' => 'Your donation "' . $donation->category . '" has been claimed.',
        ]);
    }

        return back()->with('success', 'Donation status updated successfully');

}



      // Update donation
public function update(Request $request, Donation $donation)
{
    // Verify the donation belongs to the current user
    if ($donation->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized action.'], 403);
    }

    // Only allow updating if status is pending
    if ($donation->status !== 'pending') {
        return response()->json(['message' => 'You can only update donations with pending status'], 403);
    }

    $validated = $request->validate([
        'wearable_type' => 'nullable|string',
        'size' => 'nullable|string',
        'quantity' => 'required|integer|min:1',
        'condition' => 'required|string',
        'available_date' => 'required|date',
        'notes' => 'nullable|string'
    ]);

    $donation->update($validated);

    return response()->json(['success' => 'Donation updated successfully!']);
}

// Delete donation
public function destroy(Donation $donation)
{
    // Verify the donation belongs to the current user
    if ($donation->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized action.'], 403);
    }

    // Only allow deleting if status is pending
    if ($donation->status !== 'pending') {
        return response()->json(['message' => 'You can only delete donations with pending status'], 403);
    }

    $donation->delete();
    return response()->json(['success' => 'Donation deleted successfully!']);
}
    public function show(Donation $donation)
{
    return response()->json($donation);
}

public function store_donation(Request $request)
{
    $validated = $request->validate([
        'category' => 'required|string',
        'subcategory' => 'required|string',
        'quantity' => 'required|integer',
        'unit' => 'nullable|string', // Changed to nullable
        'condition' => 'required|string',
        'available_date' => 'required|date',
        'notes' => 'nullable|string',
        'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        'item_description' => 'nullable|string',
        'accessories_included' => 'nullable|string',
        'tested_functionality' => 'nullable|string',
        'expiration_date' => 'nullable|date',
        'data_privacy_agreement' => 'sometimes|boolean',
        'size_distribution' => 'nullable|json',
    ]);

    // Handle file uploads
    $photoPaths = [];
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $photoPaths[] = $photo->store('donation_photo', 'public');
        }
    }

    // Handle anonymous name
    $fullName = $request->is_anonymous ? $this->convertToAnonymous($request->full_name) : $request->full_name;

    $donations = [];
    
    // Check if we have size distribution (multiple sizes)
    if ($request->has('size_distribution') && !empty($request->size_distribution)) {
        $sizeDistribution = json_decode($request->size_distribution, true);
        
        // Create separate donation for each size with quantity
        foreach ($sizeDistribution as $size => $quantity) {
            if ($quantity > 0) {
                $donation = Donation::create([
                    'user_id' => auth()->id(),
                    'full_name' => $fullName,
                    'contact_number' => $request->contact_number,
                    'location' => $request->location,
                    'category' => $request->category,
                    'subcategory' => $request->subcategory,
                    'wearable_type' => $request->wearable_type,
                    'size' => $size,
                    'quantity' => $quantity,
                    'unit' => 'pieces', // Set default for wearables
                    'available_quantity' => $quantity,
                    'condition' => $request->condition,
                    'notes' => $request->notes,
                    'specific_items' => $request->specific_items,
                    'item_description' => $request->item_description,
                    'accessories_included' => $request->accessories_included,
                    'tested_functionality' => $request->tested_functionality,
                    'data_privacy_agreement' => $request->has('data_privacy_agreement'),
                    'expiration_date' => $request->expiration_date,
                    'is_anonymous' => $request->has('is_anonymous'),
                    'available_date' => $request->available_date,
                    'donation_photo' => !empty($photoPaths) ? json_encode($photoPaths) : null,
                ]);
                
                $donations[] = $donation;
            }
        }
    } else {
        // Single donation (for non-wearable items or single size wearables)
        $donation = Donation::create([
            'user_id' => auth()->id(),
            'full_name' => $fullName,
            'contact_number' => $request->contact_number,
            'location' => $request->location,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'wearable_type' => $request->wearable_type,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'unit' => $request->unit ?? 'pieces', // Default to pieces if not provided
            'available_quantity' => $request->quantity,
            'condition' => $request->condition,
            'notes' => $request->notes,
            'specific_items' => $request->specific_items,
            'item_description' => $request->item_description,
            'accessories_included' => $request->accessories_included,
            'tested_functionality' => $request->tested_functionality,
            'data_privacy_agreement' => $request->has('data_privacy_agreement'),
            'expiration_date' => $request->expiration_date,
            'is_anonymous' => $request->has('is_anonymous'),
            'available_date' => $request->available_date,
            'donation_photo' => !empty($photoPaths) ? json_encode($photoPaths) : null,
        ]);
        
        $donations[] = $donation;
    }

    // Send email notification
    $subject = 'New Donation Submitted';
    $totalItems = count($donations);
    
    $body = "
        A new donation has been submitted.\n\n
        Full Name: {$fullName}
        Contact Number: {$request->contact_number}
        Location: {$request->location}
        Category: {$request->category}
        Subcategory: {$request->subcategory}
        Total Donations Created: {$totalItems}
        Condition: {$request->condition}
        Available Date: {$request->available_date}
        Notes: " . ($request->notes ?? 'N/A') . "
        Specific Items: " . ($request->specific_items ?? 'N/A') . "
        Anonymous: " . ($request->has('is_anonymous') ? 'Yes' : 'No') . "
    ";

    Mail::raw($body, function ($message) use ($subject) {
        $message->to('cycleofgiving2025@gmail.com')
                ->subject($subject);
    });

    $message = $totalItems > 1 ? 
        "{$totalItems} donations submitted successfully and email notification sent!" :
        "Donation submitted successfully and email notification sent!";

    // Use redirect with session flash data
    return redirect()->route('donationuser')->with('success', $message);
}


// Helper function for anonymous names
private function convertToAnonymous($fullName)
{
    return preg_replace_callback('/\b\w+/', function($matches) {
        $word = $matches[0];
        if (strlen($word) <= 1) return $word;
        return $word[0] . str_repeat('*', strlen($word) - 1);
    }, $fullName);
}
}
