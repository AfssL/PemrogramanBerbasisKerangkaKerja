<?php
namespace Config;
use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\{CSRF, DebugToolbar, Honeypot, InvalidChars, SecureHeaders, Cors, ForceHTTPS, PageCache, PerformanceMetrics};
class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'=>CSRF::class, 'toolbar'=>DebugToolbar::class, 'honeypot'=>Honeypot::class,
        'invalidchars'=>InvalidChars::class, 'secureheaders'=>SecureHeaders::class,
        'cors'=>Cors::class, 'forcehttps'=>ForceHTTPS::class, 'pagecache'=>PageCache::class,
        'performance'=>PerformanceMetrics::class,
        'auth'=>\App\Filters\AuthFilter::class, 'admin'=>\App\Filters\AdminFilter::class,
    ];
    public array $required = ['before'=>[], 'after'=>[]];
    public array $globals = ['before'=>['csrf'], 'after'=>['secureheaders']];
    public array $methods = [];
    public array $filters = [];
}
