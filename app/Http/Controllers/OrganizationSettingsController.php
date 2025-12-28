<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use App\Services\BookingNumberService;

class OrganizationSettingsController extends Controller
{
    protected $bookingNumberService;

    public function __construct(BookingNumberService $bookingNumberService)
    {
        $this->bookingNumberService = $bookingNumberService;
    }

    /**
     * Show organization settings page
     */
    public function index(Organization $organization)
    {
        $this->authorize('view', $organization);

        // Get current settings
        $masterPrefix = $organization->getMasterPrefix();
        $showMasterPrefix = $organization->getShowMasterPrefix();
        $orgCode = $organization->getBookingMiniSlug();
        $centerPrefix = $organization->getCenterPrefix();
        $currentStart = $organization->getBookingNumberStart();
        $currentFormat = $organization->getBookingNumberFormat();

        // Generate sample booking numbers
        $samples = $organization->getSampleBookingNumbers(5);

        return view('organization.settings', compact(
            'organization',
            'masterPrefix',
            'showMasterPrefix',
            'orgCode',
            'centerPrefix',
            'currentStart',
            'currentFormat',
            'samples'
        ));
    }

    /**
     * Update booking number settings
     */
    public function updateBookingNumbers(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'booking_number_master_prefix' => ['required', 'string', 'max:5', 'regex:/^[A-Z]+$/'],
            'booking_number_show_master' => ['nullable', 'boolean'],
            'booking_number_center_prefix' => ['nullable', 'string', 'max:5', 'regex:/^[A-Z]*$/'],
            'booking_number_start' => ['required', 'integer', 'min:1', 'max:99999'],
            'booking_number_format' => ['required', 'in:dotted,compact'],
        ]);

        // Update settings
        $organization->setMasterPrefix($validated['booking_number_master_prefix']);
        $organization->setShowMasterPrefix($request->has('booking_number_show_master'));
        $organization->setCenterPrefix($validated['booking_number_center_prefix'] ?? '');
        $organization->setBookingNumberStart($validated['booking_number_start']);
        $organization->setBookingNumberFormat($validated['booking_number_format']);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Booking number settings updated successfully!');
    }

    /**
     * Preview booking numbers (AJAX)
     */
    public function previewBookingNumbers(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'master_prefix' => ['required', 'string', 'max:5'],
            'show_master' => ['nullable', 'boolean'],
            'center_prefix' => ['nullable', 'string', 'max:5'],
            'start' => ['required', 'integer', 'min:1', 'max:99999'],
            'format' => ['required', 'in:dotted,compact'],
        ]);

        $orgCode = $organization->getBookingMiniSlug();
        $samples = [];

        for ($i = 0; $i < 5; $i++) {
            $sequence = str_pad($validated['start'] + $i, 5, '0', STR_PAD_LEFT);
            
            $parts = [];
            
            // Add master prefix if visible
            if ($validated['show_master'] ?? true) {
                $parts[] = $validated['master_prefix'];
            }
            
            // Add organization code (always)
            $parts[] = $orgCode;
            
            // Add center prefix if provided
            if (!empty($validated['center_prefix'])) {
                $parts[] = $validated['center_prefix'];
            }
            
            // Add sequence number
            $parts[] = $sequence;
            
            // Join based on format
            if ($validated['format'] === 'compact') {
                $samples[] = implode('', $parts);
            } else {
                $samples[] = implode('.', $parts);
            }
        }

        return response()->json([
            'success' => true,
            'samples' => $samples,
        ]);
    }

    /**
     * Update organization information
     */
    public function updateOrganizationInfo(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'full_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'fax' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        $organization->update($validated);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Organization information updated successfully!');
    }

    /**
     * Update organization logo
     */
    public function updateLogo(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'logo' => ['required', 'image', 'mimes:jpeg,png,jpg,svg', 'max:2048'], // 2MB max
        ]);

        // Delete old logo if exists
        if ($organization->logo) {
            \Storage::disk('public')->delete($organization->logo);
        }

        // Store new logo
        $path = $request->file('logo')->store('logos', 'public');
        
        $organization->update(['logo' => $path]);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Logo updated successfully!');
    }

    /**
     * Delete organization logo
     */
    public function deleteLogo(Organization $organization)
    {
        $this->authorize('update', $organization);

        if ($organization->logo) {
            \Storage::disk('public')->delete($organization->logo);
            $organization->update(['logo' => null]);
        }

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Logo deleted successfully!');
    }

    /**
     * Update branding colors
     */
    public function updateBrandingColors(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'primary' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $organization->setBrandingColors($validated);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Branding colors updated successfully!');
    }

    /**
     * Reset branding colors to default
     */
    public function resetBrandingColors(Organization $organization)
    {
        $this->authorize('update', $organization);

        $organization->update(['branding_colors' => null]);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Branding colors reset to default!');
    }

    /**
     * Update email branding
     */
    public function updateEmailBranding(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'header_text' => ['nullable', 'string', 'max:500'],
            'footer_text' => ['nullable', 'string', 'max:500'],
            'signature' => ['nullable', 'string', 'max:1000'],
            'use_custom_template' => ['nullable', 'boolean'],
            'show_logo' => ['nullable', 'boolean'],
        ]);

        // Convert checkboxes to boolean
        $validated['use_custom_template'] = $request->has('use_custom_template');
        $validated['show_logo'] = $request->has('show_logo');

        $organization->setEmailBranding($validated);

        return redirect()
            ->route('organization.settings', $organization)
            ->with('success', 'Email branding updated successfully!');
    }
}
