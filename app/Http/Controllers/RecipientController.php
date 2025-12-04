<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\RecipientRequest;
use App\Models\GalleryModel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\DonationMatched;
use App\Models\CustomNotification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;


class RecipientController extends Controller
{
public function show_request()
{
    $auth = Auth::user();
    $recipientcount = RecipientRequest::where('user_id', auth()->id())->count();
    $requests = RecipientRequest::where('user_id', auth()->id())->get();
    
    // Get most donated items for smart recommendations
    $mostDonatedItems = $this->getMostDonatedItems();
    
    // Debug the data
    logger('Most Donated Items:', ['count' => $mostDonatedItems->count(), 'items' => $mostDonatedItems->toArray()]);
    
    return view('recipient.request', compact('auth', 'requests', 'recipientcount', 'mostDonatedItems'));
}
public function store_request(Request $request)
{
    try {
        // Check maximum request limit (10 requests per user)
        $userRequestCount = RecipientRequest::where('user_id', auth()->id())->count();
        if ($userRequestCount >= 10) {
            return redirect()->back()->withErrors(['limit' => 'You have reached the maximum limit of 10 requests.']);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'subcategory' => 'required|string|max:50',
            'wearable_type' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:20',
            'quantity' => 'required|integer|min:1|max:20',
            'unit' => 'nullable|string|max:20', // Make it nullable
            'description' => 'required|string|min:10|max:1000',
            'urgency' => 'required|in:asap,within_week,within_month,flexible',
            'severity' => 'required|in:low,medium,high,critical,disaster',
            'condition' => 'required|string|max:100',
            'specific_items' => 'nullable|string|max:255',
            'item_description' => 'nullable|string|max:255',
            'accessories_included' => 'nullable|string|max:255',
            'functionality_requirement' => 'nullable|string|max:100',
            'expiration_preference' => 'nullable|string|max:100',
        ], [
            'quantity.max' => 'Maximum quantity per item is 20.',
            'description.min' => 'Please provide a more detailed description (at least 10 characters).',
            'description.max' => 'Description should not exceed 1000 characters.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        // Prepare data for database
        $requestData = [
            'user_id' => auth()->id(),
            'full_name' => $validated['full_name'],
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address'],
            'category' => $validated['category'],
            'subcategory' => $validated['subcategory'],
            'wearable_type' => $validated['wearable_type'] ?? null,
            'size' => $validated['size'] ?? null,
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'] ?? 'pieces', // Default to 'pieces'
            'remaining_quantity' => $validated['quantity'],
            'condition' => $validated['condition'],
            'description' => $validated['description'],
            'urgency' => $validated['urgency'],
            'severity' => $validated['severity'],
            'status' => 'pending',
            'specific_items' => $validated['specific_items'] ?? null,
            'item_description' => $validated['item_description'] ?? null,
            'accessories_included' => $validated['accessories_included'] ?? null,
            'functionality_requirement' => $validated['functionality_requirement'] ?? null,
            'expiration_preference' => $validated['expiration_preference'] ?? null,
        ];

        // Save to DB
        RecipientRequest::create($requestData);

        // Send email notification
        $this->sendRequestNotification($requestData);

        return redirect()->back()->with('success', 'Request submitted successfully! Our team will review your request.');

    } catch (\Exception $e) {
        // Log the actual error for debugging
        \Log::error('Request submission error: ' . $e->getMessage());
        \Log::error('Request data: ', $request->all());
        
        return redirect()->back()->withErrors(['error' => 'An error occurred while submitting your request. Please try again.']);
    }
}

private function getMostDonatedItems()
{
    return DB::table('donations')
        ->select(
            'subcategory',
            DB::raw('COUNT(*) as donation_count'),
            DB::raw('SUM(quantity) as total_quantity_donated'),
            DB::raw('SUM(available_quantity) as total_available_quantity')
        )
        ->whereIn('status', ['approved', 'pending']) // Show both approved and pending donations
        ->groupBy('subcategory')
        ->orderByDesc('donation_count')
        ->orderByDesc('total_quantity_donated')
        ->limit(5)
        ->get();
}
    private function sendRequestNotification($requestData)
    {
        $subject = 'New Request Received - Urgency: ' . strtoupper($requestData['severity']);
        
        $severityBadge = match($requestData['severity']) {
            'disaster' => '🚨 DISASTER RELIEF',
            'critical' => '🔴 CRITICAL',
            'high' => '🟠 HIGH',
            'medium' => '🟡 MEDIUM',
            'low' => '🟢 LOW',
        };

        $body = "
        🆕 NEW REQUEST RECEIVED - {$severityBadge}

        📋 Personal Information:
        👤 Full Name: {$requestData['full_name']}
        📞 Contact Number: {$requestData['contact_number']}
        📍 Address: {$requestData['address']}
        
        🎯 Request Details:
        📁 Category: {$requestData['category']}
        📂 Subcategory: {$requestData['subcategory']}
        📦 Quantity: {$requestData['quantity']} {$requestData['unit']}
        ✅ Condition Required: {$requestData['condition']}
        ⚡ Urgency: " . ucfirst(str_replace('_', ' ', $requestData['urgency'])) . "
        🚨 Severity Level: " . ucfirst($requestData['severity']) . "

        📝 Additional Details:
        " . ($requestData['wearable_type'] ? "👕 Wearable Type: {$requestData['wearable_type']}\n" : "") .
        ($requestData['size'] ? "📏 Size: {$requestData['size']}\n" : "") .
        ($requestData['specific_items'] ? "📋 Specific Items: {$requestData['specific_items']}\n" : "") .
        ($requestData['item_description'] ? "📝 Item Description: {$requestData['item_description']}\n" : "") .
        ($requestData['accessories_included'] ? "🔌 Required Accessories: {$requestData['accessories_included']}\n" : "") .
        ($requestData['functionality_requirement'] ? "⚙️ Functionality Requirement: {$requestData['functionality_requirement']}\n" : "") .
        ($requestData['expiration_preference'] ? "📅 Expiration Preference: {$requestData['expiration_preference']}\n" : "") . "
        
        📖 Description/Reason:
        {$requestData['description']}

        ⏰ Submitted: " . now()->format('Y-m-d H:i:s') . "
        ";

        Mail::raw($body, function ($message) use ($subject, $requestData) {
            $message->to('cycleofgiving2025@gmail.com')
                    ->subject($subject);
        });
    }

    public function landingpagerecipient()
    {
        $auth = Auth::user();
        return view('recipient.landingpage.landingpagerecipient', compact('auth'));
    }

    public function aboutuspagerecipient()
    {
        $auth = Auth::user();
        return view('recipient.aboutuspage.aboutuspagerecipient', compact('auth'));
    }

    public function gallerypagerecipient()
    {
        $auth = Auth::user();
        $gallery = GalleryModel::all();
        return view('recipient.gallery.gallerypagerecipient',compact('auth','gallery'));
    }

    // Renamed from 'editRequest' to 'edit' to align with Laravel resource naming.
    public function edit($id)
    {
        $request = RecipientRequest::findOrFail($id);

        // Check if the authenticated user owns this request and if its status is 'pending'
        if ($request->user_id !== auth()->id() || $request->status !== 'pending') {
            return response()->json(['error' => 'Could not fetch request data. The request is not editable.'], 403);
        }

        return response()->json($request);
    }

    // The 'updateStatus' method appears to be for an admin action. We'll leave it as is.
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $recipientRequest = RecipientRequest::findOrFail($id);

        $recipientRequest->status = $request->status;
        $recipientRequest->save();

        return redirect()->back()->with('success', 'Request has been ' . $request->status . ' successfully!');
    }

    // The 'store_request' method is correct for creating a new request.
//  public function store_request(Request $request)
// {
//     $validated = $request->validate([
//         'full_name' => 'required|string|max:255',
//         'contact_number' => 'required|string|max:20',
//         'address' => 'required|string|max:255',
//         'category' => 'required|string|max:50',
//         'subcategory' => 'required|string|max:50',
//         'wearable_type' => 'nullable|string|max:100',
//         'size' => 'nullable|string|max:20',
//         'quantity' => 'required|integer|min:1',
//         'unit' => 'required|string|max:20',
//         'description' => 'required|string',
//         'urgency' => 'required|in:asap,within_week,within_month,flexible',
//         'condition' => 'required|string|max:100',
        
//         // New fields for additional categories
//         'specific_items' => 'nullable|string|max:255',
//         'item_description' => 'nullable|string|max:255',
//         'accessories_included' => 'nullable|string|max:255',
//         'functionality_requirement' => 'nullable|string|max:100',
//         'expiration_preference' => 'nullable|string|max:100',
//     ]);

//     // Prepare data for database
//     $requestData = [
//         'user_id' => auth()->id(),
//         'full_name' => $validated['full_name'],
//         'contact_number' => $validated['contact_number'],
//         'address' => $validated['address'],
//         'category' => $validated['category'],
//         'subcategory' => $validated['subcategory'],
//         'wearable_type' => $validated['wearable_type'] ?? null,
//         'size' => $validated['size'] ?? null,
//         'quantity' => $validated['quantity'],
//         'unit' => $validated['unit'],
//         'remaining_quantity' => $validated['quantity'], // Initially same as requested quantity
//         'condition' => $validated['condition'],
//         'description' => $validated['description'],
//         'urgency' => $validated['urgency'],
//         'status' => 'pending',
        
//         // New fields
//         'specific_items' => $validated['specific_items'] ?? null,
//         'item_description' => $validated['item_description'] ?? null,
//         'accessories_included' => $validated['accessories_included'] ?? null,
//         'functionality_requirement' => $validated['functionality_requirement'] ?? null,
//         'expiration_preference' => $validated['expiration_preference'] ?? null,
//     ];

//     // Save to DB
//     RecipientRequest::create($requestData);

//     // Build email content
//     $subject = 'New Request Received';
//     $body = "
//         A new request has been submitted.\n\n
//         Personal Information:
//         Full Name: {$requestData['full_name']}
//         Contact Number: {$requestData['contact_number']}
//         Address: {$requestData['address']}
        
//         Request Details:
//         Category: {$requestData['category']}
//         Subcategory: {$requestData['subcategory']}
//         Quantity: {$requestData['quantity']} {$requestData['unit']}
//         Condition Required: {$requestData['condition']}
//         Urgency: {$requestData['urgency']}
        
//         Additional Details:
//         " . ($requestData['wearable_type'] ? "Wearable Type: {$requestData['wearable_type']}\n" : "") .
//         ($requestData['size'] ? "Size: {$requestData['size']}\n" : "") .
//         ($requestData['specific_items'] ? "Specific Items: {$requestData['specific_items']}\n" : "") .
//         ($requestData['item_description'] ? "Item Description: {$requestData['item_description']}\n" : "") .
//         ($requestData['accessories_included'] ? "Required Accessories: {$requestData['accessories_included']}\n" : "") .
//         ($requestData['functionality_requirement'] ? "Functionality Requirement: {$requestData['functionality_requirement']}\n" : "") .
//         ($requestData['expiration_preference'] ? "Expiration Preference: {$requestData['expiration_preference']}\n" : "") . "
        
//         Description/Reason:
//         {$requestData['description']}
//     ";

//     // Send email directly
//     Mail::raw($body, function ($message) use ($subject) {
//         $message->to('cycleofgiving2025@gmail.com')
//                 ->subject($subject);
//     });

//     return redirect()->back()->with('success', 'Request submitted successfully and email notification sent!');
// }


    // The 'updateRequest' method is correct for updating a request.
    public function update(Request $request, $id)
    {
        $recipientRequest = RecipientRequest::findOrFail($id);

        // Check if the authenticated user owns this request
        if ($recipientRequest->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Validate the request
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'description' => 'required|string|max:500',
            'urgency' => 'required|in:asap,within_week,within_month,flexible,specific',
            'specific_date' => 'nullable|required_if:urgency,specific|date|after:today'
        ]);

        $recipientRequest->update($validated);

        return redirect()->back()->with('success', 'Request updated successfully!');
    }

    // Renamed from 'deleteRequest' to 'destroy' to align with Laravel resource naming.
    public function delete_request($id)
    {
        $request = RecipientRequest::findOrFail($id);

        // Check if the authenticated user owns this request
        if ($request->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->delete();

        return redirect()->back()->with('success', 'Request deleted successfully!');
    }
}
