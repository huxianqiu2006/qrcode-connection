<?php
declare (strict_types = 1);

namespace app\middleware;

class CorsMiddleware
{
    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        
        // 拦截 OPTIONS 预检请求，直接返回 204
        if ($request->isOptions()) {
            return response('', 204)
                ->header([
                    'Access-Control-Allow-Origin' => $request->header('origin') ? $request->header('origin'): '*',
                    'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
                    'Access-Control-Allow-Headers' => 'access-control-allow-headers,access-control-allow-methods,access-control-allow-origin,cache-control,content-type,x-requested-with',
                    'Access-Control-Allow-Credentials' => 'true',
                ]);
        }

        $response = $next($request);
        
        $origin = 'http://thinkphp-6.test:88';//$request->header('origin');
        $allowedOrigins = ['https://admin.example.com', 'http://thinkphp-6.test:88'];

        
        
        if (in_array($origin, $allowedOrigins)) {
            $response->header(['Access-Control-Allow-Origin'=>$origin, 'Access-Control-Allow-Credentials' => 'true']);
        }
        
        $response->header(['Access-Control-Allow-Methods'=>'GET, POST, PUT, DELETE, OPTIONS','Access-Control-Allow-Headers'=>'access-control-allow-headers,access-control-allow-methods,access-control-allow-origin,cache-control,content-type,x-requested-with']);
        return $response;
    }
}
