<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML sitemap for SEO';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating XML sitemap...');
        
        $baseUrl = config('app.url');
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        
        // Add static pages
        $pages = [
            '' => '1.0', // Home page
            '/checker' => '0.9', // Domain checker
            '/articles/domain-management' => '0.8', // Articles
            '/articles/whois-guide' => '0.8',
        ];
        
        foreach ($pages as $page => $priority) {
            $sitemap .= $this->addUrl($baseUrl . $page, $priority);
        }
        
        $sitemap .= '</urlset>';
        
        // Save sitemap to public directory
        File::put(public_path('sitemap.xml'), $sitemap);
        
        $this->info('Sitemap generated successfully at: ' . public_path('sitemap.xml'));
        $this->info('Sitemap URL: ' . $baseUrl . '/sitemap.xml');
        
        return 0;
    }
    
    /**
     * Add a URL to the sitemap
     */
    private function addUrl($url, $priority = '0.5', $changefreq = 'weekly')
    {
        $lastmod = date('Y-m-d');
        
        return "  <url>\n" .
               "    <loc>{$url}</loc>\n" .
               "    <lastmod>{$lastmod}</lastmod>\n" .
               "    <changefreq>{$changefreq}</changefreq>\n" .
               "    <priority>{$priority}</priority>\n" .
               "  </url>\n";
    }
}
