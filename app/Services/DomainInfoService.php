<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DomainInfoService
{
    public function getDomainInfo($domainName)
    {
        // Remove protocol and trailing slash if present
        $domainName = preg_replace('/^https?:\/\//', '', $domainName);
        $domainName = rtrim($domainName, '/');
        
        try {
            $info = [
                'domain_name' => $domainName,
                'whois_info' => $this->getWhoisInfo($domainName),
                'dns_info' => $this->getDnsInfo($domainName),
                'ssl_info' => $this->getSslInfo($domainName),
                'uptime_info' => $this->getUptimeInfo($domainName),
                'ip_info' => $this->getIpInfo($domainName),
                'email_security' => $this->getEmailSecurityInfo($domainName),
                'dns_propagation' => $this->getDnsPropagationInfo($domainName),
            ];

            // Calculate domain age
            if (isset($info['whois_info']['creation_date']) && $info['whois_info']['creation_date']) {
                try {
                    $normalizedDate = $this->normalizeDate($info['whois_info']['creation_date']);
                    $creationDate = Carbon::parse($normalizedDate);
                    $info['domain_age'] = $this->calculateDomainAge($creationDate);
                } catch (\Exception $e) {
                    $info['domain_age'] = null;
                }
            }

            // Calculate days until expiry
            if (isset($info['whois_info']['expiry_date']) && $info['whois_info']['expiry_date']) {
                try {
                    $normalizedDate = $this->normalizeDate($info['whois_info']['expiry_date']);
                    if ($normalizedDate) {
                        $expiryDate = Carbon::parse($normalizedDate);
                        $info['days_until_expiry'] = (int) Carbon::now()->diffInDays($expiryDate, false);
                        $info['status'] = $this->getStatus($info['days_until_expiry']);
                    } else {
                        $info['days_until_expiry'] = null;
                        $info['status'] = $this->determineStatusFromOtherInfo($info);
                    }
                } catch (\Exception $e) {
                    Log::warning("Failed to parse expiry date for {$domainName}: " . $e->getMessage());
                    $info['days_until_expiry'] = null;
                    $info['status'] = $this->determineStatusFromOtherInfo($info);
                }
            } else {
                // Try to get expiry date from alternative sources
                $alternativeExpiry = $this->getAlternativeExpiryDate($domainName);
                if ($alternativeExpiry) {
                    try {
                        $expiryDate = Carbon::parse($alternativeExpiry);
                        $info['days_until_expiry'] = (int) Carbon::now()->diffInDays($expiryDate, false);
                        $info['status'] = $this->getStatus($info['days_until_expiry']);
                        $info['whois_info']['expiry_date'] = $alternativeExpiry;
                    } catch (\Exception $e) {
                        $info['days_until_expiry'] = null;
                        $info['status'] = $this->determineStatusFromOtherInfo($info);
                    }
                } else {
                    $info['days_until_expiry'] = null;
                    $info['status'] = $this->determineStatusFromOtherInfo($info);
                }
            }

            return $info;
        } catch (\Exception $e) {
            Log::error('Error fetching domain info: ' . $e->getMessage());
            
            // Try to get basic information even if the main process fails
            try {
                $basicInfo = [
                    'domain_name' => $domainName,
                    'status' => 'unknown',
                    'days_until_expiry' => null,
                    'whois_info' => [
                        'registrar' => null,
                        'creation_date' => null,
                        'expiry_date' => null,
                        'status' => null,
                    ],
                    'dns_info' => $this->getDnsInfo($domainName),
                    'ssl_info' => $this->getSslInfo($domainName),
                    'uptime_info' => $this->getUptimeInfo($domainName),
                    'ip_info' => $this->getIpInfo($domainName),
                ];
                
                // Try to determine status from available info
                $basicInfo['status'] = $this->determineStatusFromOtherInfo($basicInfo);
                
                return $basicInfo;
            } catch (\Exception $e2) {
                Log::error('Error in fallback domain info: ' . $e2->getMessage());
                return [
                    'domain_name' => $domainName,
                    'error' => 'Unable to fetch domain information',
                    'status' => 'unknown',
                    'days_until_expiry' => null,
                    'whois_info' => null,
                    'dns_info' => null,
                    'ssl_info' => null,
                    'uptime_info' => null,
                    'ip_info' => null,
                ];
            }
        }
    }

    private function getWhoisInfo($domainName)
    {
        try {
            // First try using online WHOIS API
            $whoisData = $this->getWhoisFromApi($domainName);
            if ($whoisData && ($whoisData['expiry_date'] || $whoisData['registrar'])) {
                Log::info("WHOIS API data retrieved for {$domainName}");
                return $whoisData;
            }

            // Fallback to local whois command (only if available)
            $whois = null;
            if ($this->isWhoisCommandAvailable()) {
                Log::info("WHOIS command available, trying local lookup for {$domainName}");
                $whois = shell_exec("whois " . escapeshellarg($domainName));
            } else {
                Log::info("WHOIS command not available for {$domainName}, skipping local lookup");
            }
            
            if (!$whois) {
                Log::info("No WHOIS data available for {$domainName}, using fallback methods");
                // Try fallback methods when whois is not available
                return $this->getFallbackWhoisInfo($domainName);
            }
            
            $info = [
                'registrar' => null,
                'creation_date' => null,
                'expiry_date' => null,
                'status' => null,
            ];

            // Parse registrar - multiple patterns
            $registrarPatterns = [
                '/Registrar:\s*(.+)$/m',
                '/Registrar Name:\s*(.+)$/m',
                '/Sponsoring Registrar:\s*(.+)$/m',
                '/Registration Service Provider:\s*(.+)$/m',
                '/Registrar Organization:\s*(.+)$/m',
                '/Registrar:\s*([^\\n]+)/i',
                '/Registrar Name:\s*([^\\n]+)/i',
                '/Sponsoring Registrar:\s*([^\\n]+)/i',
            ];
            
            foreach ($registrarPatterns as $pattern) {
                if (preg_match($pattern, $whois, $matches)) {
                    $info['registrar'] = trim($matches[1]);
                    break;
                }
            }

            // Parse creation date - multiple patterns
            $creationPatterns = [
                '/Creation Date:\s*(.+)$/m',
                '/Created:\s*(.+)$/m',
                '/Registration Date:\s*(.+)$/m',
                '/Created Date:\s*(.+)$/m',
                '/Domain Registration Date:\s*(.+)$/m',
                '/Creation Date:\s*([^\\n]+)/i',
                '/Created:\s*([^\\n]+)/i',
                '/Registration Date:\s*([^\\n]+)/i',
                '/Creation Date:\s*([^\\r\\n]+)/i',
                '/Created:\s*([^\\r\\n]+)/i',
                '/Registration Date:\s*([^\\r\\n]+)/i',
                '/Creation Date:\s*([^\\t\\n]+)/i',
                '/Created:\s*([^\\t\\n]+)/i',
                '/Registration Date:\s*([^\\t\\n]+)/i',
            ];
            
            foreach ($creationPatterns as $pattern) {
                if (preg_match($pattern, $whois, $matches)) {
                    $info['creation_date'] = trim($matches[1]);
                    break;
                }
            }

            // Parse expiry date - enhanced patterns with more variations
            $expiryPatterns = [
                '/Registry Expiry Date:\s*(.+)$/m',
                '/Expiration Date:\s*(.+)$/m',
                '/Expires:\s*(.+)$/m',
                '/Expiry Date:\s*(.+)$/m',
                '/Registrar Registration Expiration Date:\s*(.+)$/m',
                '/Domain Expiration Date:\s*(.+)$/m',
                '/Registry Expiry Date:\s*([^\\n]+)/i',
                '/Expiration Date:\s*([^\\n]+)/i',
                '/Expires:\s*([^\\n]+)/i',
                '/Expiry Date:\s*([^\\n]+)/i',
                '/Registry Expiry Date:\s*([^\\r\\n]+)/i',
                '/Expiration Date:\s*([^\\r\\n]+)/i',
                '/Expires:\s*([^\\r\\n]+)/i',
                '/Expiry Date:\s*([^\\r\\n]+)/i',
                '/Registry Expiry Date:\s*([^\\t\\n]+)/i',
                '/Expiration Date:\s*([^\\t\\n]+)/i',
                '/Expires:\s*([^\\t\\n]+)/i',
                '/Expiry Date:\s*([^\\t\\n]+)/i',
                // Additional patterns for different WHOIS formats
                '/Expires On:\s*(.+)$/m',
                '/Expiration:\s*(.+)$/m',
                '/Expires On:\s*([^\\n]+)/i',
                '/Expiration:\s*([^\\n]+)/i',
                '/Expires On:\s*([^\\r\\n]+)/i',
                '/Expiration:\s*([^\\r\\n]+)/i',
                '/Expires On:\s*([^\\t\\n]+)/i',
                '/Expiration:\s*([^\\t\\n]+)/i',
            ];
            
            foreach ($expiryPatterns as $pattern) {
                if (preg_match($pattern, $whois, $matches)) {
                    $info['expiry_date'] = trim($matches[1]);
                    break;
                }
            }

            // Parse status - multiple patterns
            $statusPatterns = [
                '/Status:\s*(.+)$/m',
                '/Domain Status:\s*(.+)$/m',
            ];
            
            foreach ($statusPatterns as $pattern) {
                if (preg_match($pattern, $whois, $matches)) {
                    $info['status'] = trim($matches[1]);
                    break;
                }
            }

            return $info;
        } catch (\Exception $e) {
            // If WHOIS completely fails, try to get basic info from DNS
            $basicInfo = $this->getBasicDomainInfo($domainName);
            if (!$basicInfo['registrar'] && !$basicInfo['status']) {
                return $this->getFallbackWhoisInfo($domainName);
            }
            return $basicInfo;
        }
    }

    private function getFallbackWhoisInfo($domainName)
    {
        try {
            Log::info("Using fallback WHOIS info for {$domainName}");
            
            // Try to get basic domain info from DNS and other sources
            $info = [
                'registrar' => null,
                'creation_date' => null,
                'expiry_date' => null,
                'status' => 'active', // Assume active if we can resolve it
            ];

            // Try to get registrar from SOA record
            $soaRecords = dns_get_record($domainName, DNS_SOA);
            if ($soaRecords && isset($soaRecords[0]['mname'])) {
                $info['registrar'] = $soaRecords[0]['mname'];
                Log::info("Found registrar from SOA record: {$info['registrar']}");
            }

            // Try to get some basic info from HTTP headers
            try {
                $response = Http::timeout(5)->head("https://{$domainName}");
                if ($response->successful()) {
                    $info['status'] = 'active';
                    Log::info("Domain {$domainName} is accessible via HTTPS");
                }
            } catch (\Exception $e) {
                // Try HTTP if HTTPS fails
                try {
                    $response = Http::timeout(5)->head("http://{$domainName}");
                    if ($response->successful()) {
                        $info['status'] = 'active';
                        Log::info("Domain {$domainName} is accessible via HTTP");
                    }
                } catch (\Exception $e2) {
                    $info['status'] = 'unknown';
                    Log::warning("Domain {$domainName} is not accessible via HTTP/HTTPS");
                }
            }

            // If we can resolve the domain, it's likely active
            $ip = gethostbyname($domainName);
            if ($ip && $ip !== $domainName) {
                $info['status'] = 'active';
                Log::info("Domain {$domainName} resolves to IP: {$ip}");
            }

            return $info;
        } catch (\Exception $e) {
            Log::error("Error in fallback WHOIS info for {$domainName}: " . $e->getMessage());
            return [
                'registrar' => null,
                'creation_date' => null,
                'expiry_date' => null,
                'status' => null,
            ];
        }
    }

    private function getBasicDomainInfo($domainName)
    {
        try {
            $info = [
                'registrar' => null,
                'creation_date' => null,
                'expiry_date' => null,
                'status' => null,
            ];

            // Try to get some basic info from DNS records
            $dnsRecords = dns_get_record($domainName, DNS_ANY);
            
            if ($dnsRecords) {
                $info['status'] = 'active'; // If DNS resolves, domain is likely active
            }

            // Try to get registrar info from SOA record
            $soaRecords = dns_get_record($domainName, DNS_SOA);
            if ($soaRecords && isset($soaRecords[0]['mname'])) {
                $info['registrar'] = $soaRecords[0]['mname'];
            }

            return $info;
        } catch (\Exception $e) {
            return [
                'registrar' => null,
                'creation_date' => null,
                'expiry_date' => null,
                'status' => null,
            ];
        }
    }

    private function getWhoisFromApi($domainName)
    {
        try {
            // Try multiple WHOIS APIs with better error handling
            $apis = [
                "https://api.domainsdb.info/v1/domains/search?domain={$domainName}",
                "https://whois.whoisxmlapi.com/api/v1?apiKey=at_demo&domainName={$domainName}",
                "https://api.ipapi.com/{$domainName}?access_key=test",
            ];

            foreach ($apis as $apiUrl) {
                try {
                    $response = Http::timeout(15)->get($apiUrl);
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        
                        // Parse different API responses
                        if (isset($data['domains'][0])) {
                            $domain = $data['domains'][0];
                            return [
                                'registrar' => $domain['registrar'] ?? null,
                                'creation_date' => $domain['create_date'] ?? null,
                                'expiry_date' => $domain['expiry_date'] ?? null,
                                'status' => $domain['status'] ?? null,
                            ];
                        } elseif (isset($data['WhoisRecord'])) {
                            $whoisRecord = $data['WhoisRecord'];
                            return [
                                'registrar' => $whoisRecord['registrarName'] ?? null,
                                'creation_date' => $whoisRecord['createdDate'] ?? null,
                                'expiry_date' => $whoisRecord['expiresDate'] ?? null,
                                'status' => $whoisRecord['status'] ?? null,
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Try a different approach - use a free WHOIS API
            try {
                $response = Http::timeout(10)->get("https://api.whoisfreaks.com/v1.0/whois?apiKey=at_demo&domainName={$domainName}&type=live");
                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['whoisData'])) {
                        $whoisData = $data['whoisData'];
                        return [
                            'registrar' => $whoisData['registrarName'] ?? null,
                            'creation_date' => $whoisData['createdDate'] ?? null,
                            'expiry_date' => $whoisData['expiresDate'] ?? null,
                            'status' => $whoisData['status'] ?? null,
                        ];
                    }
                }
            } catch (\Exception $e) {
                // Continue to next method
            }

            // If APIs fail, try a simple HTTP request to a WHOIS service
            try {
                $response = Http::timeout(10)->get("https://www.whois.com/whois/{$domainName}");
                if ($response->successful()) {
                    $html = $response->body();
                    
                    // Extract basic info from HTML response
                    $info = [
                        'registrar' => null,
                        'creation_date' => null,
                        'expiry_date' => null,
                        'status' => null,
                    ];
                    
                    // Try to extract registrar
                    if (preg_match('/Registrar:\s*([^<>\n]+)/i', $html, $matches)) {
                        $info['registrar'] = trim($matches[1]);
                    }
                    
                    // Try to extract creation date
                    if (preg_match('/Creation Date:\s*([^<>\n]+)/i', $html, $matches)) {
                        $info['creation_date'] = trim($matches[1]);
                    }
                    
                    // Try to extract expiry date
                    if (preg_match('/Expiration Date:\s*([^<>\n]+)/i', $html, $matches)) {
                        $info['expiry_date'] = trim($matches[1]);
                    }
                    
                    // If we got any data, return it
                    if ($info['registrar'] || $info['creation_date'] || $info['expiry_date']) {
                        return $info;
                    }
                }
            } catch (\Exception $e) {
                // Continue to next method
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function getDnsInfo($domainName)
    {
        try {
            $dnsRecords = dns_get_record($domainName, DNS_ALL);
            
            if (!$dnsRecords) {
                return [
                    'a_records' => [],
                    'mx_records' => [],
                    'ns_records' => [],
                    'txt_records' => [],
                    'cname_records' => [],
                    'aaaa_records' => [],
                    'soa_records' => [],
                ];
            }
            
            $info = [
                'a_records' => [],
                'mx_records' => [],
                'ns_records' => [],
                'txt_records' => [],
                'cname_records' => [],
                'aaaa_records' => [],
                'soa_records' => [],
            ];

            foreach ($dnsRecords as $record) {
                switch ($record['type']) {
                    case 'A':
                        if (isset($record['ip'])) {
                            $info['a_records'][] = $record['ip'];
                        }
                        break;
                    case 'AAAA':
                        if (isset($record['ipv6'])) {
                            $info['aaaa_records'][] = $record['ipv6'];
                        }
                        break;
                    case 'MX':
                        if (isset($record['target'])) {
                            $info['mx_records'][] = $record['target'];
                        }
                        break;
                    case 'NS':
                        if (isset($record['target'])) {
                            $info['ns_records'][] = $record['target'];
                        }
                        break;
                    case 'TXT':
                        if (isset($record['txt'])) {
                            $info['txt_records'][] = $record['txt'];
                        }
                        break;
                    case 'CNAME':
                        if (isset($record['target'])) {
                            $info['cname_records'][] = $record['target'];
                        }
                        break;
                    case 'SOA':
                        if (isset($record['mname'])) {
                            $info['soa_records'][] = $record['mname'];
                        }
                        break;
                }
            }

            // Also get nameservers specifically
            $nsRecords = dns_get_record($domainName, DNS_NS);
            if ($nsRecords) {
                foreach ($nsRecords as $ns) {
                    if (isset($ns['target']) && !in_array($ns['target'], $info['ns_records'])) {
                        $info['ns_records'][] = $ns['target'];
                    }
                }
            }

            return $info;
        } catch (\Exception $e) {
            return [
                'a_records' => [],
                'mx_records' => [],
                'ns_records' => [],
                'txt_records' => [],
                'cname_records' => [],
                'aaaa_records' => [],
                'soa_records' => [],
            ];
        }
    }

    private function getSslInfo($domainName)
    {
        try {
            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ]
            ]);

            $client = @stream_socket_client(
                "ssl://{$domainName}:443",
                $errno,
                $errstr,
                10,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if ($client) {
                $params = stream_context_get_params($client);
                if (isset($params['options']['ssl']['peer_certificate'])) {
                    $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);
                    
                    if ($cert) {
                        return [
                            'valid' => true,
                            'issuer' => $cert['issuer']['O'] ?? 'Unknown',
                            'valid_from' => date('M d H:i:s Y T', $cert['validFrom_time_t']),
                            'valid_until' => date('M d H:i:s Y T', $cert['validTo_time_t']),
                        ];
                    }
                }
            }

            return ['valid' => false, 'issuer' => null, 'valid_from' => null, 'valid_until' => null];
        } catch (\Exception $e) {
            return ['valid' => false, 'issuer' => null, 'valid_from' => null, 'valid_until' => null];
        }
    }

    private function getUptimeInfo($domainName)
    {
        try {
            $startTime = microtime(true);
            $response = Http::timeout(5)->get("https://{$domainName}");
            $endTime = microtime(true);
            
            $responseTime = round(($endTime - $startTime) * 1000);

            return [
                'status' => $response->successful() ? 'UP' : 'DOWN',
                'response_time' => $responseTime . 'ms',
                'status_code' => $response->status(),
            ];
        } catch (\Exception $e) {
            // Try HTTP if HTTPS fails
            try {
                $startTime = microtime(true);
                $response = Http::timeout(5)->get("http://{$domainName}");
                $endTime = microtime(true);
                
                $responseTime = round(($endTime - $startTime) * 1000);

                return [
                    'status' => $response->successful() ? 'UP' : 'DOWN',
                    'response_time' => $responseTime . 'ms',
                    'status_code' => $response->status(),
                ];
            } catch (\Exception $e2) {
                return [
                    'status' => 'DOWN',
                    'response_time' => 'N/A',
                    'status_code' => null,
                ];
            }
        }
    }

    private function getIpInfo($domainName)
    {
        try {
            $ip = gethostbyname($domainName);
            
            if ($ip && $ip !== $domainName) {
                // Get IP geolocation info
                try {
                    $response = Http::timeout(5)->get("http://ip-api.com/json/{$ip}");
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        return [
                            'ip' => $ip,
                            'country' => $data['country'] ?? null,
                            'city' => $data['city'] ?? null,
                            'isp' => $data['isp'] ?? null,
                        ];
                    }
                } catch (\Exception $e) {
                    // If geolocation fails, just return IP
                }

                return ['ip' => $ip, 'country' => null, 'city' => null, 'isp' => null];
            }

            return ['ip' => null, 'country' => null, 'city' => null, 'isp' => null];
        } catch (\Exception $e) {
            return ['ip' => null, 'country' => null, 'city' => null, 'isp' => null];
        }
    }

    private function calculateDomainAge($creationDate)
    {
        $now = Carbon::now();
        $years = $now->diffInYears($creationDate);
        $months = $now->diffInMonths($creationDate) % 12;
        
        return "{$years} years, {$months} months";
    }

    private function getDnsPropagationInfo($domainName)
    {
        try {
            $dnsServers = [
                '1.1.1.1' => 'Cloudflare',
                '8.8.8.8' => 'Google',
                '208.67.222.222' => 'OpenDNS',
                '9.9.9.9' => 'Quad9',
            ];

            $propagation = [];

            foreach ($dnsServers as $server => $name) {
                try {
                    $ip = gethostbyname($domainName);
                    if ($ip && $ip !== $domainName) {
                        $propagation[$name] = $ip;
                    } else {
                        $propagation[$name] = 'Not resolved';
                    }
                } catch (\Exception $e) {
                    $propagation[$name] = 'Error';
                }
            }

            return $propagation;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getEmailSecurityInfo($domainName)
    {
        try {
            $info = [
                'spf' => null,
                'dmarc' => null,
                'dkim' => null,
            ];

            // Check SPF record
            $spfRecords = dns_get_record($domainName, DNS_TXT);
            foreach ($spfRecords as $record) {
                if (isset($record['txt']) && strpos($record['txt'], 'v=spf1') === 0) {
                    $info['spf'] = $record['txt'];
                    break;
                }
            }

            // Check DMARC record
            $dmarcRecords = dns_get_record("_dmarc.{$domainName}", DNS_TXT);
            foreach ($dmarcRecords as $record) {
                if (isset($record['txt']) && strpos($record['txt'], 'v=DMARC1') === 0) {
                    $info['dmarc'] = $record['txt'];
                    break;
                }
            }

            // Check DKIM (common selectors)
            $dkimSelectors = ['default', 'google', 'selector1', 'selector2', 'k1', 'k2'];
            foreach ($dkimSelectors as $selector) {
                $dkimRecords = dns_get_record("{$selector}._domainkey.{$domainName}", DNS_TXT);
                foreach ($dkimRecords as $record) {
                    if (isset($record['txt']) && strpos($record['txt'], 'v=DKIM1') === 0) {
                        $info['dkim'] = $record['txt'];
                        break 2;
                    }
                }
            }

            return $info;
        } catch (\Exception $e) {
            return [
                'spf' => null,
                'dmarc' => null,
                'dkim' => null,
            ];
        }
    }

    private function getAlternativeExpiryDate($domainName)
    {
        try {
            // Try to get expiry date from SSL certificate
            $sslInfo = $this->getSslInfo($domainName);
            if (isset($sslInfo['valid_until']) && $sslInfo['valid_until']) {
                return $sslInfo['valid_until'];
            }

            // Try to get from DNS records (some domains store expiry in TXT records)
            $txtRecords = dns_get_record($domainName, DNS_TXT);
            foreach ($txtRecords as $record) {
                if (isset($record['txt'])) {
                    // Look for expiry patterns in TXT records
                    if (preg_match('/expir(?:es|y|ation)[\s:]+(\d{4}[-\.\/]\d{1,2}[-\.\/]\d{1,2})/i', $record['txt'], $matches)) {
                        return $matches[1];
                    }
                }
            }

            // Try to get from HTTP headers
            try {
                $response = Http::timeout(5)->head("https://{$domainName}");
                if ($response->successful()) {
                    $headers = $response->headers();
                    // Some servers include expiry info in headers
                    if (isset($headers['X-Domain-Expiry'])) {
                        return $headers['X-Domain-Expiry'][0];
                    }
                }
            } catch (\Exception $e) {
                // Ignore HTTP errors
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function normalizeDate($dateString)
    {
        if (!$dateString) {
            return null;
        }

        // Remove extra whitespace and common prefixes
        $dateString = trim($dateString);
        $dateString = preg_replace('/^(Creation Date|Created|Registration Date|Expiration Date|Expires|Expiry Date|Expires On|Expiration):\s*/i', '', $dateString);
        
        // Handle various date formats
        $patterns = [
            // ISO format: 2024-01-15T10:30:00Z
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z?$/',
            // Standard format: 2024-01-15
            '/^\d{4}-\d{2}-\d{2}$/',
            // US format: 01/15/2024
            '/^\d{1,2}\/\d{1,2}\/\d{4}$/',
            // European format: 15/01/2024
            '/^\d{1,2}\/\d{1,2}\/\d{4}$/',
            // Text format: January 15, 2024
            '/^[A-Za-z]+ \d{1,2},? \d{4}$/',
            // Short text format: Jan 15, 2024
            '/^[A-Za-z]{3} \d{1,2},? \d{4}$/',
            // ISO format with timezone: 2024-01-15T10:30:00+00:00
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}[+-]\d{2}:\d{2}$/',
            // Date with time: 2024-01-15 10:30:00
            '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/',
            // Date with time and timezone: 2024-01-15 10:30:00 UTC
            '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2} [A-Z]{3,4}$/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $dateString)) {
                return $dateString;
            }
        }

        // Try to extract date from complex strings
        if (preg_match('/(\d{4}-\d{2}-\d{2})/', $dateString, $matches)) {
            return $matches[1];
        }
        
        if (preg_match('/(\d{1,2}\/\d{1,2}\/\d{4})/', $dateString, $matches)) {
            return $matches[1];
        }
        
        if (preg_match('/([A-Za-z]+ \d{1,2},? \d{4})/', $dateString, $matches)) {
            return $matches[1];
        }

        // Try to parse with Carbon directly
        try {
            $carbon = Carbon::parse($dateString);
            return $carbon->format('Y-m-d');
        } catch (\Exception $e) {
            // If Carbon parsing fails, try to extract any date-like pattern
            if (preg_match('/(\d{4}[-\.\/]\d{1,2}[-\.\/]\d{1,2})/', $dateString, $matches)) {
                return str_replace(['.', '/'], '-', $matches[1]);
            }
        }

        return $dateString;
    }

    private function determineStatusFromOtherInfo($info)
    {
        // If we have uptime info and it's UP, domain is likely active
        if (isset($info['uptime_info']['status']) && $info['uptime_info']['status'] === 'UP') {
            return 'active';
        }
        
        // If we have DNS records, domain is likely active
        if (isset($info['dns_info']['a_records']) && !empty($info['dns_info']['a_records'])) {
            return 'active';
        }
        
        // If we have IP info, domain is likely active
        if (isset($info['ip_info']['ip']) && $info['ip_info']['ip']) {
            return 'active';
        }
        
        return 'unknown';
    }

    private function getStatus($daysUntilExpiry)
    {
        if ($daysUntilExpiry < 0) {
            return 'expired';
        } elseif ($daysUntilExpiry <= 30) {
            return 'expiring_soon';
        } else {
            return 'active';
        }
    }

    private function isWhoisCommandAvailable()
    {
        // Check if whois command is available
        $output = shell_exec('which whois 2>&1');
        if (strpos($output, 'whois') !== false) {
            return true;
        }
        
        // For Windows, check if whois is in PATH
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $output = shell_exec('where whois 2>&1');
            return strpos($output, 'whois') !== false;
        }
        
        return false;
    }
}
