@extends('layouts.app')

@section('content')
<div class="flex">
    <!-- Left Side Container -->
    <div class="hidden lg:block lg:w-64 lg:flex-shrink-0 lg:mr-8">
        <div class="sticky top-4 space-y-6">
            <!-- Left Side Ad 1 -->
            <div class="bg-white border border-gray-200 shadow-sm p-4">
                <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 h-60 flex items-center justify-center p-4">
                    <div class="text-center">
                        <div class="text-lg font-bold text-blue-900 mb-2">Domain Hosting</div>
                        <div class="text-sm text-blue-700 mb-3">Get 50% off hosting plans</div>
                        <div class="bg-blue-600 text-white px-4 py-2 text-sm font-medium hover:bg-blue-700 cursor-pointer">
                            Learn More
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Left Side Ad 2 -->
            <div class="bg-white border border-gray-200 shadow-sm p-4">
                <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                <div class="bg-gradient-to-br from-green-50 to-emerald-100 h-60 flex items-center justify-center p-4">
                    <div class="text-center">
                        <div class="text-lg font-bold text-green-900 mb-2">SSL Certificates</div>
                        <div class="text-sm text-green-700 mb-3">Secure your domain today</div>
                        <div class="bg-green-600 text-white px-4 py-2 text-sm font-medium hover:bg-green-700 cursor-pointer">
                            Get SSL
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Left Side Content -->
            <div class="bg-white border border-gray-200 shadow-sm p-4">
                <h3 class="text-lg font-semibold text-black mb-3">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('domains.index') }}" class="text-black hover:text-gray-700 underline">Domain Dashboard</a></li>
                    <li><a href="{{ route('domains.checker') }}" class="text-black hover:text-gray-700 underline">Domain Checker</a></li>
                    <li><a href="{{ route('register') }}" class="text-black hover:text-gray-700 underline">Create Account</a></li>
                    <li><a href="{{ route('login') }}" class="text-black hover:text-gray-700 underline">Sign In</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1">
        <div class="space-y-8">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-4xl font-bold text-black mb-4">Domain Expiry Checker</h1>
        <p class="text-lg text-gray-600 mb-8">Check domain information and expiry dates instantly</p>
    </div>

    <!-- Social Image -->
    <div class="text-center mb-8">
        <img src="{{ asset('images/socialimage.png') }}" alt="Domain Information" class="w-full h-auto">
    </div>

    <!-- Add Domain Form -->
    <div class="bg-white border border-gray-200 shadow-sm max-w-4xl mx-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Check Domain Information</h2>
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
    <div id="domainPreview" class="bg-white border border-gray-200 shadow-sm max-w-4xl mx-auto hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Domain Information</h2>
        </div>
        <div id="previewContent" class="px-6 py-4">
            <!-- Content will be populated by JavaScript -->
        </div>
    </div>

    <!-- Call to Action -->
    <!-- <div class="text-center py-8">
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 max-w-md mx-auto">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Want to save domains?</h3>
            <p class="text-sm text-gray-600 mb-4">Create an account to save and manage your domain list</p>
            <div class="space-y-2">
                <a href="{{ route('register') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                    Create Account
                </a>
                <a href="{{ route('login') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium text-black bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                    Sign In
                </a>
            </div>
        </div>
    </div> -->

    <!-- Deep Dive Article Section -->
    <div class="bg-white border border-gray-200 shadow-sm max-w-4xl mx-auto mt-12">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-black">Complete Guide to Domain Expiry Monitoring and Management</h2>
            <p class="text-sm text-gray-600 mt-2">Published: December 2024 | Updated: December 2024</p>
        </div>
        
        <div class="px-6 py-6 space-y-6">
            <!-- Introduction -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Why Domain Expiry Monitoring is Critical for Your Business</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Domain expiry monitoring is not just a technical necessity—it's a business imperative. Every year, thousands of businesses lose their domains due to expired registrations, resulting in lost revenue, damaged reputation, and disrupted operations. Our <a href="{{ route('domains.index') }}" class="text-black underline hover:text-gray-700">domain management platform</a> provides comprehensive monitoring tools to prevent these costly mistakes.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Whether you're managing a single domain or hundreds of domains across multiple registrars, understanding the intricacies of domain lifecycle management is essential for maintaining your online presence and protecting your brand.
                </p>
            </div>

                         <!-- Understanding Domain Lifecycle -->
             <div>
                 <h3 class="text-xl font-semibold text-black mb-3">Understanding the Domain Lifecycle</h3>
                 <p class="text-gray-700 leading-relaxed mb-4">
                     A domain's lifecycle consists of several critical phases that every domain owner must understand:
                 </p>
                 <ul class="list-disc list-inside space-y-2 text-gray-700 ml-4">
                     <li><strong>Registration Period:</strong> The initial registration period (typically 1-10 years)</li>
                     <li><strong>Active Period:</strong> When the domain is fully functional and accessible</li>
                     <li><strong>Expiry Warning:</strong> Notifications sent before expiration (usually 30-90 days)</li>
                     <li><strong>Grace Period:</strong> A brief window after expiry where renewal is still possible</li>
                     <li><strong>Redemption Period:</strong> A more expensive recovery period</li>
                     <li><strong>Pending Delete:</strong> Final phase before domain deletion</li>
                 </ul>
             </div>

                           <!-- In-Content Ad 1 -->
              <div class="my-8">
                  <div class="bg-white border border-gray-200 shadow-sm p-4">
                      <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                      <div class="bg-gradient-to-r from-blue-50 to-indigo-100 h-32 flex items-center justify-center p-4">
                          <div class="text-center">
                              <div class="text-lg font-bold text-blue-900 mb-1">Domain Protection</div>
                              <div class="text-sm text-blue-700 mb-2">Secure your domains with premium protection</div>
                              <div class="bg-blue-600 text-white px-4 py-1 text-sm font-medium hover:bg-blue-700 cursor-pointer inline-block">
                                  Protect Now
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

            <!-- Common Domain Expiry Scenarios -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Common Domain Expiry Scenarios and Their Impact</h3>
                
                <div class="space-y-4">
                    <div class="border-l-4 border-red-500 pl-4">
                        <h4 class="font-semibold text-black">Scenario 1: E-commerce Website Expiry</h4>
                        <p class="text-gray-700 text-sm mt-1">
                            When an e-commerce domain expires, the business immediately loses sales capability. Customers can't access the site, and competitors may capitalize on the opportunity. This can result in thousands of dollars in lost revenue per day.
                        </p>
                    </div>
                    
                    <div class="border-l-4 border-yellow-500 pl-4">
                        <h4 class="font-semibold text-black">Scenario 2: Corporate Email Disruption</h4>
                        <p class="text-gray-700 text-sm mt-1">
                            Domain expiry can break email systems, causing communication breakdowns with clients, partners, and employees. This affects business operations and can damage professional relationships.
                        </p>
                    </div>
                    
                    <div class="border-l-4 border-blue-500 pl-4">
                        <h4 class="font-semibold text-black">Scenario 3: Brand Protection Failure</h4>
                        <p class="text-gray-700 text-sm mt-1">
                            Expired domains can be purchased by competitors or cyber-squatters, leading to brand confusion, lost traffic, and potential legal issues.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Best Practices -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Best Practices for Domain Expiry Management</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <h4 class="font-semibold text-black">Proactive Monitoring</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm text-gray-700">
                            <li>Set up automated monitoring for all domains</li>
                            <li>Configure multiple notification channels</li>
                            <li>Monitor domains 90 days before expiry</li>
                            <li>Use our <a href="{{ route('domains.checker') }}" class="text-black underline hover:text-gray-700">domain checker tool</a> regularly</li>
                        </ul>
                    </div>
                    
                    <div class="space-y-3">
                        <h4 class="font-semibold text-black">Renewal Strategy</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm text-gray-700">
                            <li>Enable auto-renewal when possible</li>
                            <li>Register domains for multiple years</li>
                            <li>Keep payment methods updated</li>
                            <li>Maintain accurate contact information</li>
                        </ul>
                    </div>
                                 </div>
             </div>

                           <!-- In-Content Ad 2 -->
              <div class="my-8">
                  <div class="bg-white border border-gray-200 shadow-sm p-4">
                      <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                      <div class="bg-gradient-to-r from-green-50 to-emerald-100 h-32 flex items-center justify-center p-4">
                          <div class="text-center">
                              <div class="text-lg font-bold text-green-900 mb-1">Bulk Domain Management</div>
                              <div class="text-sm text-green-700 mb-2">Manage hundreds of domains efficiently</div>
                              <div class="bg-green-600 text-white px-4 py-1 text-sm font-medium hover:bg-green-700 cursor-pointer inline-block">
                                  Get Started
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

             <!-- Technical Considerations -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Technical Considerations for Domain Management</h3>
                
                <div class="space-y-4">
                    <div>
                        <h4 class="font-semibold text-black mb-2">DNS Management</h4>
                        <p class="text-gray-700 text-sm">
                            Proper DNS configuration is crucial for domain functionality. Ensure your nameservers are correctly configured and consider using multiple DNS providers for redundancy. Our <a href="{{ route('domains.index') }}" class="text-black underline hover:text-gray-700">domain management dashboard</a> helps you track DNS changes and configurations.
                        </p>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-black mb-2">SSL Certificate Coordination</h4>
                        <p class="text-gray-700 text-sm">
                            SSL certificates should be renewed before domain expiry to maintain security. Coordinate certificate renewals with domain renewals to ensure seamless operation.
                        </p>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-black mb-2">Backup and Recovery</h4>
                        <p class="text-gray-700 text-sm">
                            Maintain backups of your domain configurations and have a recovery plan in place. Document all domain-related information including registrar details, DNS settings, and renewal dates.
                        </p>
                    </div>
                </div>
            </div>

            <!-- SEO and Domain Management -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">SEO Implications of Domain Management</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Domain expiry can have severe SEO consequences. When a domain expires and becomes unavailable, search engines may de-index the site, causing a significant drop in organic traffic. Even after renewal, it can take weeks or months to recover search rankings.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Regular monitoring and timely renewal help maintain consistent SEO performance. Use our <a href="{{ route('domains.checker') }}" class="text-black underline hover:text-gray-700">domain expiry checker</a> to stay ahead of potential issues and protect your search engine rankings.
                                 </p>
             </div>

                           <!-- In-Content Ad 3 -->
              <div class="my-8">
                  <div class="bg-white border border-gray-200 shadow-sm p-4">
                      <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                      <div class="bg-gradient-to-r from-purple-50 to-violet-100 h-32 flex items-center justify-center p-4">
                          <div class="text-center">
                              <div class="text-lg font-bold text-purple-900 mb-1">SEO Tools</div>
                              <div class="text-sm text-purple-700 mb-2">Improve your domain's search rankings</div>
                              <div class="bg-purple-600 text-white px-4 py-1 text-sm font-medium hover:bg-purple-700 cursor-pointer inline-block">
                                  Boost SEO
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

             <!-- Legal and Compliance -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Legal and Compliance Considerations</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Domain management also involves legal considerations. Ensure compliance with ICANN policies, maintain accurate WHOIS information, and understand your rights and obligations as a domain registrant.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    For businesses operating in regulated industries, domain management may be subject to additional compliance requirements. Consult with legal professionals to ensure your domain management practices meet all applicable regulations.
                </p>
            </div>

            <!-- Tools and Resources -->
            <div>
                <h3 class="text-xl font-semibold text-black mb-3">Essential Tools and Resources</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-black mb-2">Our Platform Features</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm text-gray-700">
                            <li><a href="{{ route('domains.checker') }}" class="text-black underline hover:text-gray-700">Real-time domain expiry checker</a></li>
                            <li><a href="{{ route('domains.index') }}" class="text-black underline hover:text-gray-700">Comprehensive domain management dashboard</a></li>
                            <li>Automated expiry notifications</li>
                            <li>Bulk domain monitoring</li>
                            <li>SSL certificate tracking</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-black mb-2">External Resources</h4>
                        <ul class="list-disc list-inside space-y-1 text-sm text-gray-700">
                            <li><a href="https://icann.org" target="_blank" rel="noopener noreferrer" class="text-black underline hover:text-gray-700">ICANN Domain Information</a></li>
                            <li><a href="https://whois.icann.org" target="_blank" rel="noopener noreferrer" class="text-black underline hover:text-gray-700">WHOIS Lookup Tools</a></li>
                            <li><a href="https://dnschecker.org" target="_blank" rel="noopener noreferrer" class="text-black underline hover:text-gray-700">DNS Propagation Checker</a></li>
                            <li><a href="https://sslshopper.com" target="_blank" rel="noopener noreferrer" class="text-black underline hover:text-gray-700">SSL Certificate Checker</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Conclusion -->
            <div class="bg-gray-50 border border-gray-200 p-6">
                <h3 class="text-xl font-semibold text-black mb-3">Conclusion</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Effective domain expiry monitoring is essential for protecting your online presence and business operations. By implementing the strategies outlined in this guide and using our comprehensive <a href="{{ route('domains.index') }}" class="text-black underline hover:text-gray-700">domain management tools</a>, you can ensure your domains remain secure and functional.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Start protecting your domains today by <a href="{{ route('register') }}" class="text-black underline hover:text-gray-700">creating an account</a> and setting up automated monitoring for all your critical domains.
                </p>
            </div>

            <!-- Related Articles -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-black mb-4">Related Articles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('articles.domain-management') }}" class="block p-4 border border-gray-200 hover:border-black transition-colors">
                        <h4 class="font-medium text-black mb-2">Domain Management Best Practices</h4>
                        <p class="text-sm text-gray-600">Learn how to effectively manage multiple domains and streamline your domain operations.</p>
                    </a>
                    <a href="{{ route('articles.whois-guide') }}" class="block p-4 border border-gray-200 hover:border-black transition-colors">
                        <h4 class="font-medium text-black mb-2">Understanding Domain WHOIS Information</h4>
                        <p class="text-sm text-gray-600">A comprehensive guide to reading and interpreting WHOIS data for better domain management.</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
                 </div>
     </div>

     <!-- Right Side Container -->
     <div class="hidden lg:block lg:w-64 lg:flex-shrink-0 lg:ml-8">
         <div class="sticky top-4 space-y-6">
             <!-- Right Side Ad 1 -->
             <div class="bg-white border border-gray-200 shadow-sm p-4">
                 <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                 <div class="bg-gradient-to-br from-purple-50 to-violet-100 h-60 flex items-center justify-center p-4">
                     <div class="text-center">
                         <div class="text-lg font-bold text-purple-900 mb-2">Domain Monitoring</div>
                         <div class="text-sm text-purple-700 mb-3">Never lose your domain again</div>
                         <div class="bg-purple-600 text-white px-4 py-2 text-sm font-medium hover:bg-purple-700 cursor-pointer">
                             Start Monitoring
                         </div>
                     </div>
                 </div>
             </div>
             
             <!-- Right Side Ad 2 -->
             <div class="bg-white border border-gray-200 shadow-sm p-4">
                 <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                 <div class="bg-gradient-to-br from-orange-50 to-amber-100 h-60 flex items-center justify-center p-4">
                     <div class="text-center">
                         <div class="text-lg font-bold text-orange-900 mb-2">Website Builder</div>
                         <div class="text-sm text-orange-700 mb-3">Create your site in minutes</div>
                         <div class="bg-orange-600 text-white px-4 py-2 text-sm font-medium hover:bg-orange-700 cursor-pointer">
                             Build Now
                         </div>
                     </div>
                 </div>
             </div>
             
             <!-- Right Side Content -->
             <div class="bg-white border border-gray-200 shadow-sm p-4">
                 <h3 class="text-lg font-semibold text-black mb-3">Domain Tools</h3>
                 <ul class="space-y-2 text-sm">
                     <li><a href="https://icann.org" target="_blank" rel="noopener noreferrer" class="text-black hover:text-gray-700 underline">ICANN Information</a></li>
                     <li><a href="https://whois.icann.org" target="_blank" rel="noopener noreferrer" class="text-black hover:text-gray-700 underline">WHOIS Lookup</a></li>
                     <li><a href="https://dnschecker.org" target="_blank" rel="noopener noreferrer" class="text-black hover:text-gray-700 underline">DNS Checker</a></li>
                     <li><a href="https://sslshopper.com" target="_blank" rel="noopener noreferrer" class="text-black hover:text-gray-700 underline">SSL Checker</a></li>
                 </ul>
             </div>
             
             <!-- Right Side Ad 3 -->
             <div class="bg-white border border-gray-200 shadow-sm p-4">
                 <div class="text-xs text-gray-500 mb-2">Sponsored</div>
                 <div class="bg-gradient-to-br from-red-50 to-pink-100 h-60 flex items-center justify-center p-4">
                     <div class="text-center">
                         <div class="text-lg font-bold text-red-900 mb-2">Premium Domains</div>
                         <div class="text-sm text-red-700 mb-3">Find your perfect domain name</div>
                         <div class="bg-red-600 text-white px-4 py-2 text-sm font-medium hover:bg-red-700 cursor-pointer">
                             Search Domains
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>

 <!-- Mobile Bottom Ad -->
 <div class="lg:hidden mt-8">
     <div class="bg-white border border-gray-200 shadow-sm p-4">
         <div class="text-xs text-gray-500 mb-2">Sponsored</div>
         <div class="bg-gradient-to-r from-blue-50 to-indigo-100 h-20 flex items-center justify-center p-4">
             <div class="text-center">
                 <div class="text-sm font-bold text-blue-900 mb-1">Domain Monitoring Pro</div>
                 <div class="bg-blue-600 text-white px-3 py-1 text-xs font-medium hover:bg-blue-700 cursor-pointer inline-block">
                     Try Free
                 </div>
             </div>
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

            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-600 mb-4">Want to save this domain to your list?</p>
                <div class="space-y-2">
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                        Create Account & Save Domain
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium text-black bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 ml-2">
                        Sign In & Save Domain
                    </a>
                </div>
            </div>
        `;

        domainPreview.classList.remove('hidden');
    }

    function hidePreview() {
        domainPreview.classList.add('hidden');
    }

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
});
</script>
@endsection
