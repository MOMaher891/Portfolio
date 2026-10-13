<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inquiry::latest();

        if ($request->filled('status') && in_array($request->status, ['new', 'contacted', 'closed'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('space_type', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => Inquiry::count(),
            'new' => Inquiry::new()->count(),
            'contacted' => Inquiry::contacted()->count(),
            'closed' => Inquiry::closed()->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'counts'));
    }

    public function updateStatus(Request $request, Inquiry $inquiry): JsonResponse|RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:new,contacted,closed'],
            'internal_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry->update([
            'status' => $request->status,
            'internal_notes' => $request->has('internal_notes') ? $request->internal_notes : $inquiry->internal_notes,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $inquiry->status,
                'badge_class' => $inquiry->status_badge_class,
                'message' => 'Status updated.',
            ]);
        }

        return back()->with('success', 'Inquiry updated successfully.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();
        return back()->with('success', 'Inquiry deleted.');
    }
}
