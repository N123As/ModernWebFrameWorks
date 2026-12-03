<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Support\{Jwt,AuthInput};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
	/**
	 * @param User $user
	 * @return array
	 */
	private function info(User $user): array { return ['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'role'=>$user->role]; }
	/**
	 * @param Request $request
	 * @param Jwt $jwt
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function login(Request $request,Jwt $jwt) {		
		[$data,$error,$status]=AuthInput::read($request->getContent());	
		if(!$data) return response()->json($error,$status);	
		$user=User::where('email',$data['email'])->first();	
		if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['error'=>'Невірний email або пароль'],401);
		return response()->json(['token'=>$jwt->issue($user->id,(int)$user->token_version),'tokenType'=>'Bearer','expiresIn'=>3600,'user'=>$this->info($user)],200,['Cache-Control'=>'no-store']);
	}	
	/**
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function me(Request $request) { return response()->json(['user'=>$this->info($request->user())]); }	
	/**
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function logout(Request $request) {	
		$request->user()->increment('token_version');return response()->json(null,204);
	}
}
