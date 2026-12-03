<?php
namespace App\Http\Middleware;
use App\Models\User;
use App\Support\Jwt;
use Closure;
use Illuminate\Http\Request;
class JwtAccess
{
    /**
     * @param Jwt $jwt
     * @return void
     */
    public function __construct(private Jwt $jwt) {}
    /**
     * @param Request $request
     * @param Closure $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request,Closure $next) {
        if($request->path()=='api/auth/login' && $request->isMethod('POST')) return $next($request);
        try {
            if(!preg_match('/^Bearer ([^\s]+)$/iD',$request->header('Authorization',''),$match)) throw new \UnexpectedValueException();
            $data=$this->jwt->read($match[1]);$user=User::find((int)$data->sub);
            if(!$user || (int)$user->token_version!==$data->ver) throw new \UnexpectedValueException();
        } catch(\UnexpectedValueException|\DomainException $e) { return response()->json(['error'=>'Потрібен вхід або токен уже недійсний'],401,['WWW-Authenticate'=>'Bearer']); }
        $level=['Client'=>1,'Manager'=>2,'Admin'=>3][$user->role]??0;
        $need=in_array($request->method(),['GET','HEAD'],true) || in_array($request->path(),['api/auth/me','api/auth/logout'],true)?1:($request->isMethod('DELETE')?3:2);
        if($level<$need) return response()->json(['error'=>'Недостатньо прав'],403);
        $request->setUserResolver(fn()=>$user);
        return $next($request);
    }
}
