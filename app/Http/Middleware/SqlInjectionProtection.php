<?php

namespace App\Http\Middleware;

use App\Helpers\ResponseHelper;
use Closure;
use Illuminate\Http\Request;

class SqlInjectionProtection
{
    /**
     * SQL injection patterns to detect
     *
     * @var array
     */
    private $patterns = [
        '/(\bUNION\b.*\bSELECT\b)/i',
        '/(\bSELECT\b.*\bFROM\b)/i',
        '/(\bINSERT\b.*\bINTO\b)/i',
        '/(\bUPDATE\b.*\bSET\b)/i',
        '/(\bDELETE\b.*\bFROM\b)/i',
        '/(\bDROP\b.*\bTABLE\b)/i',
        '/(\bEXEC\b|\bEXECUTE\b)/i',
        '/(\bOR\b.*\b1\b.*\b=\b.*\b1\b)/i',
        '/(\bAND\b.*\b1\b.*\b=\b.*\b1\b)/i',
        '/(\bOR\b.*\b\'1\'=\'1\')/i',
        '/(\bAND\b.*\b\'1\'=\'1\')/i',
        // More specific patterns that indicate actual SQL injection attempts
        '/(\%27.*\bOR\b.*\%27)/i',
        '/(\%27.*\bAND\b.*\%27)/i',
        '/(\%27.*\bUNION\b)/i',
        '/(\%27.*\bSELECT\b)/i',
        '/(\%27.*\bINSERT\b)/i',
        '/(\%27.*\bUPDATE\b)/i',
        '/(\%27.*\bDELETE\b)/i',
        '/(\%27.*\bDROP\b)/i',
        '/(\-\-.*\bSELECT\b)/i',
        '/(\-\-.*\bUNION\b)/i',
        '/(;.*\bDROP\b)/i',
        '/(;.*\bDELETE\b)/i',
    ];

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip SQL injection check for certain routes that handle user-generated content
        $skipRoutes = [
            'api/shop-settings',
            'api/customers',
            'api/orders',
        ];
        
        $path = $request->path();
        foreach ($skipRoutes as $skipRoute) {
            if (str_contains($path, $skipRoute)) {
                return $next($request);
            }
        }
        
        $input = $request->all();

        foreach ($input as $key => $value) {
            if (is_string($value)) {
                foreach ($this->patterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        return ResponseHelper::error('Invalid input detected');
                    }
                }
            } elseif (is_array($value)) {
                if ($this->checkArray($value)) {
                    return ResponseHelper::error('Invalid input detected');
                }
            }
        }

        return $next($request);
    }

    /**
     * Recursively check array values
     *
     * @param array $array
     * @return bool
     */
    private function checkArray(array $array): bool
    {
        foreach ($array as $value) {
            if (is_string($value)) {
                foreach ($this->patterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        return true;
                    }
                }
            } elseif (is_array($value)) {
                if ($this->checkArray($value)) {
                    return true;
                }
            }
        }
        return false;
    }
}

