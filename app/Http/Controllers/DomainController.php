<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Domain;
use App\Services\DomainInfoService;
use Carbon\Carbon;

class DomainController extends Controller
{
    public function index()
    {
        // Public domain checker page - no authentication required
        return view('domains.checker');
    }

    public function domainsList()
    {
        // Check if we need to save a pending domain
        if (session()->has('save_pending_domain') && session()->has('pending_domain')) {
            $pendingDomain = session('pending_domain');
            $domainName = $pendingDomain['domain_name'];
            $domainInfo = $pendingDomain['domain_info'];
            
            // Check if domain already exists for this user
            $existingDomain = auth()->user()->domains()->where('domain_name', $domainName)->first();
            if (!$existingDomain) {
                // Prepare data for storage with proper null checks
                $domainData = [
                    'user_id' => auth()->id(),
                    'domain_name' => $domainName,
                    'expiry_date' => isset($domainInfo['whois_info']['expiry_date']) && $domainInfo['whois_info']['expiry_date'] ? Carbon::parse($domainInfo['whois_info']['expiry_date']) : null,
                    'status' => $domainInfo['status'] ?? 'unknown',
                    'days_until_expiry' => $domainInfo['days_until_expiry'] !== null ? (int) $domainInfo['days_until_expiry'] : null,
                    'registrar' => $domainInfo['whois_info']['registrar'] ?? null,
                    'creation_date' => isset($domainInfo['whois_info']['creation_date']) && $domainInfo['whois_info']['creation_date'] ? Carbon::parse($domainInfo['whois_info']['creation_date']) : null,
                    'domain_age' => $domainInfo['domain_age'] ?? null,
                    'ip_address' => $domainInfo['ip_info']['ip'] ?? null,
                    'name_servers' => isset($domainInfo['dns_info']['ns_records']) && is_array($domainInfo['dns_info']['ns_records']) ? implode(', ', $domainInfo['dns_info']['ns_records']) : null,
                    'ssl_valid' => $domainInfo['ssl_info']['valid'] ?? false,
                    'ssl_issuer' => $domainInfo['ssl_info']['issuer'] ?? null,
                    'ssl_valid_from' => isset($domainInfo['ssl_info']['valid_from']) && $domainInfo['ssl_info']['valid_from'] ? Carbon::parse($domainInfo['ssl_info']['valid_from']) : null,
                    'ssl_valid_until' => isset($domainInfo['ssl_info']['valid_until']) && $domainInfo['ssl_info']['valid_until'] ? Carbon::parse($domainInfo['ssl_info']['valid_until']) : null,
                    'uptime_status' => $domainInfo['uptime_info']['status'] ?? null,
                    'response_time' => $domainInfo['uptime_info']['response_time'] ?? null,
                    'dns_records' => $domainInfo['dns_info'] ?? null,
                    'whois_data' => $domainInfo['whois_info'] ?? null,
                    'email_alerts_enabled' => false,
                    'alert_days_before' => 30,
                ];
                
                Domain::create($domainData);
                
                // Set success message
                session()->flash('success', 'Domain "' . $domainName . '" has been automatically saved to your list!');
            } else {
                // Set info message if domain already exists
                session()->flash('info', 'Domain "' . $domainName . '" was already in your list.');
            }
            
            // Clean up session
            session()->forget(['save_pending_domain', 'pending_domain']);
        }
        
        // Authenticated user's domain list
        $domains = auth()->user()->domains()->orderBy('created_at', 'desc')->get();
        
        // Check if there's a scroll parameter for auto-scrolling to articles
        $scrollTo = request('scroll');
        
        return view('domains.index', compact('domains', 'scrollTo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'domain_name' => 'required|string|max:255',
        ]);

        $domainName = $request->input('domain_name');
        
        // Check if domain already exists for this user
        $existingDomain = auth()->user()->domains()->where('domain_name', $domainName)->first();
        if ($existingDomain) {
            return redirect()->route('domains.index')->with('error', 'Domain already exists in your list!');
        }
        
        // Get comprehensive domain information
        $domainService = new DomainInfoService();
        $domainInfo = $domainService->getDomainInfo($domainName);
        
        // Prepare data for storage with proper null checks
        $domainData = [
            'user_id' => auth()->id(),
            'domain_name' => $domainName,
            'expiry_date' => isset($domainInfo['whois_info']['expiry_date']) && $domainInfo['whois_info']['expiry_date'] ? Carbon::parse($domainInfo['whois_info']['expiry_date']) : null,
            'status' => $domainInfo['status'] ?? 'unknown',
            'days_until_expiry' => $domainInfo['days_until_expiry'] !== null ? (int) $domainInfo['days_until_expiry'] : null,
            'registrar' => $domainInfo['whois_info']['registrar'] ?? null,
            'creation_date' => isset($domainInfo['whois_info']['creation_date']) && $domainInfo['whois_info']['creation_date'] ? Carbon::parse($domainInfo['whois_info']['creation_date']) : null,
            'domain_age' => $domainInfo['domain_age'] ?? null,
            'ip_address' => $domainInfo['ip_info']['ip'] ?? null,
            'name_servers' => isset($domainInfo['dns_info']['ns_records']) && is_array($domainInfo['dns_info']['ns_records']) ? implode(', ', $domainInfo['dns_info']['ns_records']) : null,
            'ssl_valid' => $domainInfo['ssl_info']['valid'] ?? false,
            'ssl_issuer' => $domainInfo['ssl_info']['issuer'] ?? null,
            'ssl_valid_from' => isset($domainInfo['ssl_info']['valid_from']) && $domainInfo['ssl_info']['valid_from'] ? Carbon::parse($domainInfo['ssl_info']['valid_from']) : null,
            'ssl_valid_until' => isset($domainInfo['ssl_info']['valid_until']) && $domainInfo['ssl_info']['valid_until'] ? Carbon::parse($domainInfo['ssl_info']['valid_until']) : null,
            'uptime_status' => $domainInfo['uptime_info']['status'] ?? null,
            'response_time' => $domainInfo['uptime_info']['response_time'] ?? null,
            'dns_records' => $domainInfo['dns_info'] ?? null,
            'whois_data' => $domainInfo['whois_info'] ?? null,
            'email_alerts_enabled' => $request->has('email_alerts_enabled'),
            'alert_days_before' => $request->input('alert_days_before', 30),
        ];
        
        Domain::create($domainData);

        return redirect()->route('domains.index')->with('success', 'Domain added successfully!');
    }

    public function destroy(Domain $domain)
    {
        // Ensure user can only delete their own domains
        if ($domain->user_id !== auth()->id()) {
            return redirect()->route('domains.index')->with('error', 'Unauthorized action!');
        }
        
        $domain->delete();
        return redirect()->route('domains.index')->with('success', 'Domain removed successfully!');
    }

    public function checkDomain(Request $request)
    {
        $request->validate([
            'domain_name' => 'required|string|max:255',
        ]);

        $domainName = $request->input('domain_name');
        
        // Get comprehensive domain information
        $domainService = new DomainInfoService();
        $domainInfo = $domainService->getDomainInfo($domainName);
        
        // If user is not authenticated, store domain info in session for later saving
        if (!auth()->check()) {
            // Store the domain information in session
            session([
                'pending_domain' => [
                    'domain_name' => $domainName,
                    'domain_info' => $domainInfo,
                    'checked_at' => now()->toISOString()
                ]
            ]);
        }
        
        return response()->json($domainInfo);
    }

    public function savePendingDomain()
    {
        // Check if there's a pending domain in session
        if (session()->has('pending_domain') && auth()->check()) {
            $pendingDomain = session('pending_domain');
            $domainName = $pendingDomain['domain_name'];
            $domainInfo = $pendingDomain['domain_info'];
            
            // Check if domain already exists for this user
            $existingDomain = auth()->user()->domains()->where('domain_name', $domainName)->first();
            if ($existingDomain) {
                // Remove from session since domain already exists
                session()->forget('pending_domain');
                return response()->json([
                    'success' => false,
                    'message' => 'Domain already exists in your list!'
                ]);
            }
            
            // Prepare data for storage with proper null checks
            $domainData = [
                'user_id' => auth()->id(),
                'domain_name' => $domainName,
                'expiry_date' => isset($domainInfo['whois_info']['expiry_date']) && $domainInfo['whois_info']['expiry_date'] ? Carbon::parse($domainInfo['whois_info']['expiry_date']) : null,
                'status' => $domainInfo['status'] ?? 'unknown',
                'days_until_expiry' => $domainInfo['days_until_expiry'] !== null ? (int) $domainInfo['days_until_expiry'] : null,
                'registrar' => $domainInfo['whois_info']['registrar'] ?? null,
                'creation_date' => isset($domainInfo['whois_info']['creation_date']) && $domainInfo['whois_info']['creation_date'] ? Carbon::parse($domainInfo['whois_info']['creation_date']) : null,
                'domain_age' => $domainInfo['domain_age'] ?? null,
                'ip_address' => $domainInfo['ip_info']['ip'] ?? null,
                'name_servers' => isset($domainInfo['dns_info']['ns_records']) && is_array($domainInfo['dns_info']['ns_records']) ? implode(', ', $domainInfo['dns_info']['ns_records']) : null,
                'ssl_valid' => $domainInfo['ssl_info']['valid'] ?? false,
                'ssl_issuer' => $domainInfo['ssl_info']['issuer'] ?? null,
                'ssl_valid_from' => isset($domainInfo['ssl_info']['valid_from']) && $domainInfo['ssl_info']['valid_from'] ? Carbon::parse($domainInfo['ssl_info']['valid_from']) : null,
                'ssl_valid_until' => isset($domainInfo['ssl_info']['valid_until']) && $domainInfo['ssl_info']['valid_until'] ? Carbon::parse($domainInfo['ssl_info']['valid_until']) : null,
                'uptime_status' => $domainInfo['uptime_info']['status'] ?? null,
                'response_time' => $domainInfo['uptime_info']['response_time'] ?? null,
                'dns_records' => $domainInfo['dns_info'] ?? null,
                'whois_data' => $domainInfo['whois_info'] ?? null,
                'email_alerts_enabled' => false,
                'alert_days_before' => 30,
            ];
            
            Domain::create($domainData);
            
            // Remove from session after successful save
            session()->forget('pending_domain');
            
            return response()->json([
                'success' => true,
                'message' => 'Domain saved successfully!'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'No pending domain to save.'
        ]);
    }

    public function getDomainDetails(Domain $domain)
    {
        try {
            \Log::info("getDomainDetails called for domain: {$domain->domain_name}, user_id: {$domain->user_id}, auth_id: " . auth()->id());
            
            // Ensure user can only view their own domains
            if ($domain->user_id !== auth()->id()) {
                \Log::warning("Unauthorized access attempt for domain {$domain->domain_name}");
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action!'
                ], 403);
            }

            // Get fresh domain information using the same method as checkDomain
            $domainService = new DomainInfoService();
            $domainInfo = $domainService->getDomainInfo($domain->domain_name);

            // If we got an error from the service, return the stored domain info instead
            if (isset($domainInfo['error'])) {
                \Log::warning("Domain service returned error for {$domain->domain_name}, using stored data");
                return response()->json([
                    'success' => true,
                    'domain' => $domain,
                    'fresh_info' => null,
                    'message' => 'Using stored domain information (live check unavailable)'
                ]);
            }

            \Log::info("Successfully retrieved domain details for {$domain->domain_name}");
            return response()->json([
                'success' => true,
                'domain' => $domain,
                'fresh_info' => $domainInfo
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getDomainDetails: ' . $e->getMessage());
            
            // Return stored domain info even if fresh check fails
            return response()->json([
                'success' => true,
                'domain' => $domain,
                'fresh_info' => null,
                'message' => 'Using stored domain information (live check failed)'
            ]);
        }
    }

    public function refresh(Domain $domain)
    {
        // Ensure user can only refresh their own domains
        if ($domain->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action!'
            ], 403);
        }
        
        try {
            // Get fresh domain information
            $domainService = new DomainInfoService();
            $domainInfo = $domainService->getDomainInfo($domain->domain_name);
            
            // Update domain with fresh data
            $domain->update([
                'expiry_date' => isset($domainInfo['whois_info']['expiry_date']) && $domainInfo['whois_info']['expiry_date'] ? Carbon::parse($domainInfo['whois_info']['expiry_date']) : null,
                'status' => $domainInfo['status'] ?? 'unknown',
                'days_until_expiry' => $domainInfo['days_until_expiry'] !== null ? (int) $domainInfo['days_until_expiry'] : null,
                'registrar' => $domainInfo['whois_info']['registrar'] ?? null,
                'creation_date' => isset($domainInfo['whois_info']['creation_date']) && $domainInfo['whois_info']['creation_date'] ? Carbon::parse($domainInfo['whois_info']['creation_date']) : null,
                'domain_age' => $domainInfo['domain_age'] ?? null,
                'ip_address' => $domainInfo['ip_info']['ip'] ?? null,
                'name_servers' => isset($domainInfo['dns_info']['ns_records']) && is_array($domainInfo['dns_info']['ns_records']) ? implode(', ', $domainInfo['dns_info']['ns_records']) : null,
                'ssl_valid' => $domainInfo['ssl_info']['valid'] ?? false,
                'ssl_issuer' => $domainInfo['ssl_info']['issuer'] ?? null,
                'ssl_valid_from' => isset($domainInfo['ssl_info']['valid_from']) && $domainInfo['ssl_info']['valid_from'] ? Carbon::parse($domainInfo['ssl_info']['valid_from']) : null,
                'ssl_valid_until' => isset($domainInfo['ssl_info']['valid_until']) && $domainInfo['ssl_info']['valid_until'] ? Carbon::parse($domainInfo['ssl_info']['valid_until']) : null,
                'uptime_status' => $domainInfo['uptime_info']['status'] ?? null,
                'response_time' => $domainInfo['uptime_info']['response_time'] ?? null,
                'dns_records' => $domainInfo['dns_info'] ?? null,
                'whois_data' => $domainInfo['whois_info'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Domain information refreshed successfully',
                'domain' => $domain->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to refresh domain information: ' . $e->getMessage()
            ], 500);
        }
    }

    public function domainManagementArticle()
    {
        // Check if user is authenticated
        if (auth()->check()) {
            // Redirect to domains index with anchor for auto-scroll
            return redirect()->route('domains.index', ['scroll' => 'domain-management']);
        }
        
        // Store the intended destination in session
        session(['intended_article' => 'domain-management']);
        return redirect()->route('register');
    }

    public function whoisGuideArticle()
    {
        // Check if user is authenticated
        if (auth()->check()) {
            // Redirect to domains index with anchor for auto-scroll
            return redirect()->route('domains.index', ['scroll' => 'whois-guide']);
        }
        
        // Store the intended destination in session
        session(['intended_article' => 'whois-guide']);
        return redirect()->route('register');
    }

    public function updateAlerts(Request $request, Domain $domain)
    {
        \Log::info('updateAlerts called', [
            'domain_id' => $domain->id,
            'domain_name' => $domain->domain_name,
            'user_id' => auth()->id(),
            'request_data' => $request->all()
        ]);

        // Ensure user can only update their own domains
        if ($domain->user_id !== auth()->id()) {
            \Log::warning('Unauthorized alert update attempt', [
                'domain_id' => $domain->id,
                'domain_user_id' => $domain->user_id,
                'auth_user_id' => auth()->id()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action!'
            ], 403);
        }

        try {
            $request->validate([
                'email_alerts_enabled' => 'boolean',
                'alert_days_before' => 'integer|min:1|max:365',
            ]);

            $domain->update([
                'email_alerts_enabled' => $request->input('email_alerts_enabled', false),
                'alert_days_before' => $request->input('alert_days_before', 30),
            ]);

            \Log::info('Alert settings updated successfully', [
                'domain_id' => $domain->id,
                'email_alerts_enabled' => $domain->email_alerts_enabled,
                'alert_days_before' => $domain->alert_days_before
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email alert settings updated successfully',
                'domain' => $domain->fresh()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating alert settings', [
                'domain_id' => $domain->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating alert settings: ' . $e->getMessage()
            ], 500);
        }
    }
}
