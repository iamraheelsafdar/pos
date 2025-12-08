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
        '/(\bSCRIPT\b)/i',
        '/(\bOR\b.*\b1\b.*\b=\b.*\b1\b)/i',
        '/(\bAND\b.*\b1\b.*\b=\b.*\b1\b)/i',
        '/(\bOR\b.*\b\'1\'=\'1\')/i',
        '/(\bAND\b.*\b\'1\'=\'1\')/i',
        '/(\%27)|(\')|(\-\-)|(\%23)|(#)/i',
        '/((\%3D)|(=))[^\n]*((\%27)|(\')|(\-\-)|(\%3B)|(;))/i',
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

