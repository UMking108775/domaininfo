@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Add Domain Form -->
    <div class="bg-white border border-gray-200 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Add New Domain</h2>
        </div>
        <div class="px-6 py-4">
            <form id="domainForm" class="space-y-4">
                @csrf
                <div>
                    <label for="domain_name" class="block text-sm font-medium text-gray-700 mb-2">Domain Name</label>
                    <input type="text" 
                           name="domain_name" 
                           id="domain_name" 
                           value="{{ old('domain_name') }}"
                           placeholder="example.com"
                           class="w-full px-3 py-2 border border-gray-300 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                    <div id="domainError" class="mt-1 text-sm text-red-600 hidden"></div>
                </div>
                <div>
                    <button type="submit" 
                            id="submitBtn"
                            class="bg-black text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                        <span id="btnText">Check Domain Expiry</span>
                        <span id="loadingSpinner" class="hidden">
                            <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Fetching domain information...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Domain Preview -->
    <div id="domainPreview" class="bg-white border border-gray-200 shadow-sm hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Domain Information</h2>
        </div>
        <div id="previewContent" class="px-6 py-4">
            <!-- Content will be populated by JavaScript -->
        </div>
    </div>

    <!-- Domains List -->
    <div class="bg-white border border-gray-200 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Your Domain List</h2>
        </div>
        <div class="overflow-hidden">
            @if($domains->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Left</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registrar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SSL Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email Alerts</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($domains as $domain)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $domain->domain_name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold {{ $domain->status_badge_color }}">
                                            {{ ucfirst(str_replace('_', ' ', $domain->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($domain->expiry_date)
                                            {{ $domain->expiry_date->format('M d, Y') }}
                                        @else
                                            <span class="text-gray-500">Unknown</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($domain->days_until_expiry !== null)
                                            @if($domain->days_until_expiry < 0)
                                                <span class="text-red-600 font-medium">{{ abs($domain->days_until_expiry) }} days expired</span>
                                            @elseif($domain->days_until_expiry <= 30)
                                                <span class="text-yellow-600 font-medium">{{ $domain->days_until_expiry }} days</span>
                                            @else
                                                <span class="text-green-600 font-medium">{{ $domain->days_until_expiry }} days</span>
                                            @endif
                                        @else
                                            <div class="flex items-center space-x-2">
                                                <span class="text-gray-500">Unknown</span>
                                                <button onclick="refreshDomainInfo('{{ $domain->id }}')" 
                                                        class="text-blue-600 hover:text-blue-900 text-xs" 
                                                        title="Refresh domain info">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $domain->registrar ?: 'Unknown' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $domain->ip_address ?: 'Unknown' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($domain->ssl_valid)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold bg-green-100 text-green-800">
                                                Valid
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold bg-red-100 text-red-800">
                                                Invalid
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($domain->email_alerts_enabled)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800">
                                                {{ $domain->alert_days_before }} days
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800">
                                                Disabled
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <button onclick="showDomainDetails('{{ $domain->id }}')" 
                                                class="text-blue-600 hover:text-blue-900 mr-2">
                                            Details
                                        </button>
                                        <button onclick="showAlertSettings('{{ $domain->id }}', {{ $domain->email_alerts_enabled ? 'true' : 'false' }}, {{ $domain->alert_days_before }})" 
                                                class="text-green-600 hover:text-green-900 mr-2">
                                            Alerts
                                        </button>
                                        <form action="{{ route('domains.destroy', $domain) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to remove this domain?')"
                                                    class="text-red-600 hover:text-red-900">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-8 text-center">
                    <div class="text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No domains in your list</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by adding a domain to check its expiry status.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Domain Details Modal -->
<div id="domainModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-6xl shadow-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Domain Details</h3>
            <button onclick="closeDomainModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="modalContent" class="max-h-96 overflow-y-auto">
            <!-- Content will be populated by JavaScript -->
        </div>
    </div>
</div>

<!-- Alert Settings Modal -->
<div id="alertModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-md shadow-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Email Alert Settings</h3>
            <button onclick="closeAlertModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="alertModalContent" class="space-y-4">
            <!-- Content will be populated by JavaScript -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('domainForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const domainError = document.getElementById('domainError');
    const domainPreview = document.getElementById('domainPreview');
    const previewContent = document.getElementById('previewContent');

    // Handle email alert checkbox toggle
    document.addEventListener('change', function(e) {
        if (e.target.id === 'email_alerts_enabled') {
            const alertSettings = document.getElementById('alertSettings');
            if (e.target.checked) {
                alertSettings.classList.remove('hidden');
            } else {
                alertSettings.classList.add('hidden');
            }
        }
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const domainName = document.getElementById('domain_name').value.trim();
        
        if (!domainName) {
            showError('Please enter a domain name');
            return;
        }

        // Show loading state
        setLoadingState(true);
        hideError();
        hidePreview();

        // Fetch domain information
        fetch('{{ route("domains.check") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ domain_name: domainName })
        })
        .then(response => response.json())
        .then(data => {
            setLoadingState(false);
            
            if (data.error) {
                showError(data.error);
            } else {
                showPreview(data);
            }
        })
        .catch(error => {
            setLoadingState(false);
            showError('An error occurred while fetching domain information');
            console.error('Error:', error);
        });
    });

    function setLoadingState(loading) {
        if (loading) {
            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');
        } else {
            submitBtn.disabled = false;
            btnText.classList.remove('hidden');
            loadingSpinner.classList.add('hidden');
        }
    }

    function showError(message) {
        domainError.textContent = message;
        domainError.classList.remove('hidden');
    }

    function hideError() {
        domainError.classList.add('hidden');
    }

    function showPreview(data) {
        const statusColor = getStatusColor(data.status);
        const daysText = data.days_until_expiry !== null ? 
            (data.days_until_expiry < 0 ? 
                `${Math.abs(data.days_until_expiry)} days expired` : 
                `${data.days_until_expiry} days left`) : 
            (data.whois_info?.expiry_date ? 'Date available but calculation failed' : 'Unknown');

        previewContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Domain:</span>
                            <span class="text-sm text-gray-900">${data.domain_name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold ${statusColor}">
                                ${data.status ? data.status.replace('_', ' ') : 'Unknown'}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Days Until Expiry:</span>
                            <span class="text-sm text-gray-900">${daysText}</span>
                        </div>
                        ${data.domain_age ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Domain Age:</span>
                            <span class="text-sm text-gray-900">${data.domain_age}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Registration Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Registration Information</h3>
                    <div class="space-y-3">
                        ${data.whois_info?.registrar ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Registrar:</span>
                            <span class="text-sm text-gray-900">${data.whois_info.registrar}</span>
                        </div>
                        ` : ''}
                        ${data.whois_info?.creation_date ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Creation Date:</span>
                            <span class="text-sm text-gray-900">${formatDate(data.whois_info.creation_date)}</span>
                        </div>
                        ` : ''}
                        ${data.whois_info?.expiry_date ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Expiration Date:</span>
                            <span class="text-sm text-gray-900">${formatDate(data.whois_info.expiry_date)}</span>
                        </div>
                        ` : ''}
                        ${data.whois_info?.status ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <span class="text-sm text-gray-900">${data.whois_info.status}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Technical Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Technical Information</h3>
                    <div class="space-y-3">
                        ${data.ip_info?.ip ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">IP Address:</span>
                            <span class="text-sm text-gray-900">${data.ip_info.ip}</span>
                        </div>
                        ` : ''}
                        ${data.dns_info?.ns_records?.length > 0 ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Name Servers:</span>
                            <span class="text-sm text-gray-900">${data.dns_info.ns_records.join(', ')}</span>
                        </div>
                        ` : ''}
                        ${data.uptime_info?.status ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Uptime Status:</span>
                            <span class="text-sm text-gray-900">${data.uptime_info.status}</span>
                        </div>
                        ` : ''}
                        ${data.uptime_info?.response_time ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Response Time:</span>
                            <span class="text-sm text-gray-900">${data.uptime_info.response_time}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- SSL Certificate -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">SSL Certificate</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Valid:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold ${data.ssl_info?.valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${data.ssl_info?.valid ? 'Yes' : 'No'}
                            </span>
                        </div>
                        ${data.ssl_info?.issuer ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Issuer:</span>
                            <span class="text-sm text-gray-900">${data.ssl_info.issuer}</span>
                        </div>
                        ` : ''}
                        ${data.ssl_info?.valid_until ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Valid Until:</span>
                            <span class="text-sm text-gray-900">${data.ssl_info.valid_until}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <form action="{{ route('domains.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="domain_name" value="${data.domain_name}">
                    
                    <!-- Email Alert Settings -->
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Email Alert Settings</h4>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       id="email_alerts_enabled" 
                                       name="email_alerts_enabled" 
                                       value="1" 
                                       class="h-4 w-4 text-black focus:ring-black border-gray-300">
                                <label for="email_alerts_enabled" class="ml-2 block text-sm text-gray-900">
                                    Enable email alerts for this domain
                                </label>
                            </div>
                            
                            <div id="alertSettings" class="pl-6 space-y-3 hidden">
                                <div>
                                    <label for="alert_days_before" class="block text-sm font-medium text-gray-700 mb-1">
                                        Send alert when domain expires in:
                                    </label>
                                    <select name="alert_days_before" 
                                            id="alert_days_before" 
                                            class="w-full px-3 py-2 border border-gray-300 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                                        <option value="7">7 days</option>
                                        <option value="14">14 days</option>
                                        <option value="30" selected>30 days</option>
                                        <option value="60">60 days</option>
                                        <option value="90">90 days</option>
                                    </select>
                                </div>
                                <p class="text-sm text-gray-600">
                                    You'll receive an email notification when your domain is about to expire.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="bg-black text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                        Add Domain to List
                    </button>
                </form>
            </div>
        `;

        domainPreview.classList.remove('hidden');
    }

    function hidePreview() {
        domainPreview.classList.add('hidden');
    }

});

function getStatusColor(status) {
    switch(status) {
        case 'active': return 'bg-green-100 text-green-800';
        case 'expiring_soon': return 'bg-yellow-100 text-yellow-800';
        case 'expired': return 'bg-red-100 text-red-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

function formatDate(dateString) {
    if (!dateString) return 'Unknown';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
}

function showDomainDetails(domainId) {
    const modal = document.getElementById('domainModal');
    const modalContent = document.getElementById('modalContent');
    
    // Show loading state
    modalContent.innerHTML = `
        <div class="text-center py-8">
            <svg class="animate-spin h-8 w-8 text-gray-400 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-500">Loading domain details...</p>
        </div>
    `;
    
    modal.classList.remove('hidden');
    
    // Fetch domain details
    fetch(`/domains/${domainId}/details`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                displayDomainDetails(data.domain, data.fresh_info, data.message);
            } else {
                modalContent.innerHTML = `
                    <div class="text-center py-8">
                        <p class="text-red-500">Error: ${data.message}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            modalContent.innerHTML = `
                <div class="text-center py-8">
                    <p class="text-red-500">Failed to load domain details. Please try again.</p>
                    <p class="text-sm text-gray-500 mt-2">Error details: ${error.message}</p>
                </div>
            `;
        });
}

function displayDomainDetails(domain, freshInfo, message = null) {
    const modalContent = document.getElementById('modalContent');
    const statusColor = getStatusColor(domain.status);
    const daysText = domain.days_until_expiry !== null ? 
        (domain.days_until_expiry < 0 ? 
            `${Math.abs(domain.days_until_expiry)} days expired` : 
            `${domain.days_until_expiry} days left`) : 
        'Unknown';

    modalContent.innerHTML = `
        <div class="space-y-6">
            <!-- Domain Header -->
            <div class="border-b border-gray-200 pb-4">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">${domain.domain_name}</h2>
                <div class="flex items-center space-x-4">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold ${statusColor}">
                        ${domain.status ? domain.status.replace('_', ' ') : 'Unknown'}
                    </span>
                    <span class="text-sm text-gray-600">Added: ${formatDate(domain.created_at)}</span>
                </div>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Domain:</span>
                            <span class="text-sm text-gray-900">${domain.domain_name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold ${statusColor}">
                                ${domain.status ? domain.status.replace('_', ' ') : 'Unknown'}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Days Until Expiry:</span>
                            <span class="text-sm text-gray-900">${daysText}</span>
                        </div>
                        ${domain.domain_age ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Domain Age:</span>
                            <span class="text-sm text-gray-900">${domain.domain_age}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Registration Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Registration Information</h3>
                    <div class="space-y-3">
                        ${domain.registrar ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Registrar:</span>
                            <span class="text-sm text-gray-900">${domain.registrar}</span>
                        </div>
                        ` : ''}
                        ${domain.creation_date ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Creation Date:</span>
                            <span class="text-sm text-gray-900">${formatDate(domain.creation_date)}</span>
                        </div>
                        ` : ''}
                        ${domain.expiry_date ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Expiration Date:</span>
                            <span class="text-sm text-gray-900">${formatDate(domain.expiry_date)}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- Technical Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Technical Information</h3>
                    <div class="space-y-3">
                        ${domain.ip_address ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">IP Address:</span>
                            <span class="text-sm text-gray-900">${domain.ip_address}</span>
                        </div>
                        ` : ''}
                        ${domain.name_servers ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Name Servers:</span>
                            <span class="text-sm text-gray-900">${domain.name_servers}</span>
                        </div>
                        ` : ''}
                        ${domain.uptime_status ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Uptime Status:</span>
                            <span class="text-sm text-gray-900">${domain.uptime_status}</span>
                        </div>
                        ` : ''}
                        ${domain.response_time ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Response Time:</span>
                            <span class="text-sm text-gray-900">${domain.response_time}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>

                <!-- SSL Certificate -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">SSL Certificate</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Valid:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold ${domain.ssl_valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${domain.ssl_valid ? 'Yes' : 'No'}
                            </span>
                        </div>
                        ${domain.ssl_issuer ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Issuer:</span>
                            <span class="text-sm text-gray-900">${domain.ssl_issuer}</span>
                        </div>
                        ` : ''}
                        ${domain.ssl_valid_until ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Valid Until:</span>
                            <span class="text-sm text-gray-900">${formatDate(domain.ssl_valid_until)}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>

            <!-- Fresh Information Section -->
            ${freshInfo ? `
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Latest Information (Live Check)</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Current Status:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold ${getStatusColor(freshInfo.status)}">
                                ${freshInfo.status ? freshInfo.status.replace('_', ' ') : 'Unknown'}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Days Until Expiry:</span>
                            <span class="text-sm text-gray-900">${freshInfo.days_until_expiry !== null ? 
                                (freshInfo.days_until_expiry < 0 ? 
                                    `${Math.abs(freshInfo.days_until_expiry)} days expired` : 
                                    `${freshInfo.days_until_expiry} days left`) : 
                                'Unknown'}</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        ${freshInfo.whois_info?.registrar ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Current Registrar:</span>
                            <span class="text-sm text-gray-900">${freshInfo.whois_info.registrar}</span>
                        </div>
                        ` : ''}
                        ${freshInfo.whois_info?.expiry_date ? `
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-700">Current Expiry:</span>
                            <span class="text-sm text-gray-900">${formatDate(freshInfo.whois_info.expiry_date)}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
            ` : message ? `
            <div class="border-t border-gray-200 pt-6">
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Live Check Unavailable</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>${message}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            ` : ''}

            <!-- Actions -->
            <div class="border-t border-gray-200 pt-6 flex justify-end space-x-3">
                <button onclick="refreshDomainInfo('${domain.id}')" 
                        class="bg-blue-600 text-white px-4 py-2 text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Refresh Information
                </button>
                <button onclick="closeDomainModal()" 
                        class="bg-gray-300 text-gray-700 px-4 py-2 text-sm font-medium hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Close
                </button>
            </div>
        </div>
    `;
}

function closeDomainModal() {
    document.getElementById('domainModal').classList.add('hidden');
}

function showAlertSettings(domainId, enabled, daysBefore) {
    const modal = document.getElementById('alertModal');
    const modalContent = document.getElementById('alertModalContent');
    
    modalContent.innerHTML = `
        <div class="space-y-4">
            <div class="flex items-center">
                <input type="checkbox" 
                       id="alert_enabled" 
                       ${enabled ? 'checked' : ''} 
                       class="h-4 w-4 text-black focus:ring-black border-gray-300">
                <label for="alert_enabled" class="ml-2 block text-sm text-gray-900">
                    Enable email alerts for this domain
                </label>
            </div>
            
            <div id="alertDaysSettings" class="space-y-3 ${enabled ? '' : 'hidden'}">
                <div>
                    <label for="alert_days" class="block text-sm font-medium text-gray-700 mb-1">
                        Send alert when domain expires in:
                    </label>
                    <select id="alert_days" class="w-full px-3 py-2 border border-gray-300 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                        <option value="7" ${daysBefore == 7 ? 'selected' : ''}>7 days</option>
                        <option value="14" ${daysBefore == 14 ? 'selected' : ''}>14 days</option>
                        <option value="30" ${daysBefore == 30 ? 'selected' : ''}>30 days</option>
                        <option value="60" ${daysBefore == 60 ? 'selected' : ''}>60 days</option>
                        <option value="90" ${daysBefore == 90 ? 'selected' : ''}>90 days</option>
                    </select>
                </div>
                <p class="text-sm text-gray-600">
                    You'll receive an email notification when your domain is about to expire.
                </p>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <button onclick="closeAlertModal()" 
                        class="bg-gray-300 text-gray-700 px-4 py-2 text-sm font-medium hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Cancel
                </button>
                <button onclick="saveAlertSettings('${domainId}')" 
                        class="bg-black text-white px-4 py-2 text-sm font-medium hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                    Save Settings
                </button>
            </div>
        </div>
    `;
    
    // Handle checkbox toggle
    document.getElementById('alert_enabled').addEventListener('change', function(e) {
        const alertDaysSettings = document.getElementById('alertDaysSettings');
        if (e.target.checked) {
            alertDaysSettings.classList.remove('hidden');
        } else {
            alertDaysSettings.classList.add('hidden');
        }
    });
    
    modal.classList.remove('hidden');
}

function closeAlertModal() {
    document.getElementById('alertModal').classList.add('hidden');
}

function saveAlertSettings(domainId) {
    const enabled = document.getElementById('alert_enabled').checked;
    const daysBefore = document.getElementById('alert_days').value;
    
    // Get CSRF token from meta tag or form
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value;
    
    if (!csrfToken) {
        alert('CSRF token not found. Please refresh the page and try again.');
        return;
    }
    
    fetch(`/domains/${domainId}/alerts`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            email_alerts_enabled: enabled,
            alert_days_before: parseInt(daysBefore)
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            closeAlertModal();
            // Reload the page to show updated settings
            window.location.reload();
        } else {
            alert('Failed to update alert settings: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update alert settings. Please try again. Error: ' + error.message);
    });
}

function refreshDomainInfo(domainId) {
    if (confirm('Refresh domain information? This will update the expiry date and other details.')) {
        // Show loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
        button.disabled = true;

        // Make AJAX request to refresh domain info
        fetch(`/domains/${domainId}/refresh`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload the page to show updated info
                window.location.reload();
            } else {
                alert('Failed to refresh domain info: ' + (data.message || 'Unknown error'));
                button.innerHTML = originalContent;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to refresh domain info. Please try again.');
            button.innerHTML = originalContent;
            button.disabled = false;
        });
    }
}

// Auto-scroll to articles if specified
@if(isset($scrollTo) && $scrollTo)
document.addEventListener('DOMContentLoaded', function() {
    const element = document.getElementById('{{ $scrollTo }}');
    if (element) {
        setTimeout(function() {
            element.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }, 500);
    }
});
@endif
</script>

<!-- Related Articles Section -->
<div class="mt-12 bg-white border border-gray-200 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Related Articles</h2>
    </div>
    <div class="px-6 py-6">
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Domain Management Best Practices -->
            <div id="domain-management" class="bg-gray-50 border border-gray-200 p-6">
                <h3 class="text-xl font-semibold text-black mb-3">Domain Management Best Practices</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Learn how to effectively manage multiple domains and streamline your domain operations with proven strategies and tools.
                </p>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">Key Topics Covered:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li>Centralized domain portfolio management</li>
                        <li>Automated monitoring and alert systems</li>
                        <li>Domain renewal strategies and best practices</li>
                        <li>Security measures for domain protection</li>
                        <li>Performance optimization techniques</li>
                    </ul>
                </div>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">Benefits of Proper Domain Management:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li>Prevent accidental domain expirations</li>
                        <li>Reduce administrative overhead</li>
                        <li>Improve security and compliance</li>
                        <li>Optimize costs and resource allocation</li>
                        <li>Enhance brand protection</li>
                    </ul>
                </div>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">Implementation Strategies:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li>Set up automated monitoring systems</li>
                        <li>Create standardized renewal procedures</li>
                        <li>Implement role-based access controls</li>
                        <li>Establish backup and recovery plans</li>
                        <li>Regular audit and compliance checks</li>
                    </ul>
                </div>
                <div class="bg-blue-50 border border-blue-200 p-4 mb-4">
                    <h5 class="text-sm font-medium text-blue-800 mb-2">Pro Tip:</h5>
                    <p class="text-sm text-blue-700">
                        Use our domain monitoring tool to set up automated alerts for all your domains. This ensures you never miss a renewal deadline and can proactively manage your domain portfolio.
                    </p>
                </div>
            </div>

            <!-- Understanding Domain WHOIS Information -->
            <div id="whois-guide" class="bg-gray-50 border border-gray-200 p-6">
                <h3 class="text-xl font-semibold text-black mb-3">Understanding Domain WHOIS Information</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    A comprehensive guide to reading and interpreting WHOIS data for better domain management and security.
                </p>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">What is WHOIS Data?</h4>
                    <p class="text-gray-700">
                        WHOIS is a protocol used to query databases that store information about registered domain names, IP addresses, and autonomous systems. It provides essential details about domain ownership, registration, and technical configuration.
                    </p>
                </div>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">Key WHOIS Information Fields:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li><strong>Registrant Information:</strong> Name, organization, email, phone, address</li>
                        <li><strong>Administrative Contact:</strong> Person responsible for domain management</li>
                        <li><strong>Technical Contact:</strong> Person responsible for technical issues</li>
                        <li><strong>Registration Dates:</strong> Creation, expiry, and last updated dates</li>
                        <li><strong>Name Servers:</strong> DNS servers responsible for the domain</li>
                        <li><strong>Registrar:</strong> Company that registered the domain</li>
                    </ul>
                </div>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">How to Interpret WHOIS Data:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li>Check registration and expiry dates for renewal planning</li>
                        <li>Verify registrar information for account management</li>
                        <li>Review contact information for accuracy</li>
                        <li>Monitor name server changes for security</li>
                        <li>Track domain status for compliance</li>
                    </ul>
                </div>
                <div class="space-y-3 mb-4">
                    <h4 class="text-lg font-medium text-black">Privacy and Security Considerations:</h4>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                        <li>Use WHOIS privacy protection services</li>
                        <li>Keep contact information up to date</li>
                        <li>Monitor for unauthorized changes</li>
                        <li>Implement domain locking features</li>
                        <li>Regular WHOIS data audits</li>
                    </ul>
                </div>
                <div class="bg-green-50 border border-green-200 p-4 mb-4">
                    <h5 class="text-sm font-medium text-green-800 mb-2">Security Note:</h5>
                    <p class="text-sm text-green-700">
                        Regularly check your domain's WHOIS information to ensure all details are accurate and up-to-date. This helps prevent domain hijacking and ensures proper communication from your registrar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
