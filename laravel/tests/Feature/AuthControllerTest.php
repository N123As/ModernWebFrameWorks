<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
class AuthControllerTest extends \Tests\TestCase
{
    use RefreshDatabase;
    private string $token='';
    private array $accounts=[];
    /**
     * @param string $method
     * @param string $url
     * @param array|null $data
     * @param int $code
     * @return array
     */
    private function send(string $method,string $url,?array $data=null,int $code=200): array {
        $this->withHeader('Authorization',$this->token?'Bearer '.$this->token:'');
        $res=$this->json($method,$url,$data??[])->assertStatus($code);return $res->getContent()===''?[]:$res->json();
    }
    /**
     * @param string $role
     * @return int
     */
    private function account(string $role): int {
        if(isset($this->accounts[$role])) return $this->accounts[$role];
        $user=new \App\Models\User();$user->name=$role;$user->email=strtolower($role).'@auth.test';$user->role=$role;$user->password='test-password-5';$user->save();$id=$user->id;
        return $this->accounts[$role]=$id;
    }
    /**
     * @param string $role
     * @return string
     */
    private function login(string $role): string {
        $this->account($role);
        $body=$this->send('POST','/api/auth/login',['email'=>strtolower($role).'@auth.test','password'=>'test-password-5']);
        return $this->token=$body['token'];
    }
    /**
     * @param int $n
     * @return array
     */
    private function graph(int $n): array {
        $rows=[];
        $add=function(string $table,array $data) use (&$rows) {
            $body=$this->send('POST','/api/'.$table,$data,201);
            $rows[$table]=['id'=>$body['data']['id'],'data'=>$data];return $body['data']['id'];
        };
        $client=$add('clients',['name'=>'Auth клієнт '.$n,'phone'=>'+38000000030'.$n]);
        $car=$add('cars',['client_id'=>$client,'brand'=>'Ford','model'=>'Focus','plate'=>'AUTH'.$n,'year'=>2020]);
        $service=$add('services',['name'=>'Auth послуга '.$n,'price'=>'100.00','duration'=>30]);
        $repair=$add('repairs',['car_id'=>$car,'service_id'=>$service,'repair_date'=>'2026-11-18','price'=>'100.00']);
        $part=$add('parts',['name'=>'Auth деталь '.$n,'code'=>'AUTH-'.$n,'price'=>'50.00']);
        $add('repair-parts',['repair_id'=>$repair,'part_id'=>$part,'quantity'=>1,'price'=>'50.00']);
        return $rows;
    }
    /**
     * @return void
     */
    public function testLoginAndPrivateResponses(): void {
        $this->login('Client');$body=$this->send('GET','/api/auth/me');
        self::assertSame(['id','name','email','role'],array_keys($body['user']));
        self::assertSame('Client',$body['user']['role']);
        $this->send('POST','/api/auth/login',['email'=>'client@auth.test','password'=>'wrong'],401);
        $this->send('POST','/api/auth/login',['email'=>'missing@auth.test','password'=>'wrong'],401);
        $this->send('POST','/api/auth/login',[],400);
        $this->send('POST','/api/auth/login',['email'=>'','password'=>''],422);
        $this->send('POST','/api/auth/login',['email'=>'client@auth.test','password'=>'test-password-5','role'=>'Admin'],422);
    }
    /**
     * @return void
     */
    public function testEveryCrudRequiresJwt(): void {
        $this->token='';
        foreach(['clients','cars','services','repairs','parts','repair-parts'] as $table) {
            foreach(['GET','POST'] as $method) $this->send($method,'/api/'.$table,[],401);
            foreach(['GET','PUT','PATCH','DELETE'] as $method) $this->send($method,'/api/'.$table.'/999999',[],401);
        }
        $this->send('GET','/api/auth/me',null,401);$this->send('POST','/api/auth/logout',null,401);
    }
    /**
     * @return void
     */
    public function testRoleMatrixForEveryCrud(): void {
        $this->login('Admin');$rows=$this->graph(1);
        $this->login('Client');
        foreach($rows as $table=>$row) {
            $url='/api/'.$table;
            $this->send('GET',$url);$this->send('GET',$url.'/'.$row['id']);
            $this->send('POST',$url,$row['data'],403);
            foreach(['PUT','PATCH','DELETE'] as $method) $this->send($method,$url.'/'.$row['id'],$row['data'],403);
        }
        $this->login('Manager');$manager=$this->graph(2);
        foreach($rows as $table=>$row) {
            $url='/api/'.$table.'/'.$row['id'];
            $this->send('GET','/api/'.$table);$this->send('GET',$url);
            $this->send('PUT',$url,$row['data']);$this->send('PATCH',$url,$row['data']);$this->send('DELETE',$url,null,403);
        }
        $this->login('Admin');$admin=$this->graph(3);
        foreach($admin as $table=>$row) {
            $url='/api/'.$table.'/'.$row['id'];$this->send('GET',$url);$this->send('PUT',$url,$row['data']);$this->send('PATCH',$url,$row['data']);
        }
        foreach(array_reverse($admin,true) as $table=>$row) $this->send('DELETE','/api/'.$table.'/'.$row['id'],null,204);
    }
    /**
     * @return void
     */
    public function testRejectedTokens(): void {
        $valid=$this->login('Admin');$id=$this->accounts['Admin'];$now=time();
        $base=['iss'=>'garage-lab5-laravel','sub'=>(string)$id,'iat'=>$now,'nbf'=>$now,'exp'=>$now+3600,'jti'=>str_repeat('a',32),'ver'=>0];
        $bad=['broken','a.b.c'];
        $split=explode('.',$valid);$split[2]=($split[2][0]=='a'?'b':'a').substr($split[2],1);$bad[]=implode('.',$split);
        foreach([
            ['iss'=>'other-app'],['sub'=>'999999'],['ver'=>9],['iat'=>$now-3700,'nbf'=>$now-3700,'exp'=>$now-100],
            ['iat'=>$now+100,'nbf'=>$now+100,'exp'=>$now+3700],['exp'=>null],['sub'=>null],['ver'=>'0'],
        ] as $changes) $bad[]=\Firebase\JWT\JWT::encode(array_replace($base,$changes),config('jwt.secret'),'HS256');
        $bad[]=\Firebase\JWT\JWT::encode($base,str_repeat('z',64),'HS256');
        $bad[]=\Firebase\JWT\JWT::encode($base,config('jwt.secret'),'HS512');
        $bad[]=rtrim(strtr(base64_encode('{"alg":"none"}'),'+/','-_'),'=').'.'.rtrim(strtr(base64_encode(json_encode($base)),'+/','-_'),'=').'.';
        foreach($bad as $token) { $this->token=$token;$this->send('GET','/api/clients',null,401); }
        $this->token=$valid;$this->send('GET','/api/clients');
    }
    /**
     * @return void
     */
    public function testLogoutRevocationAndCurrentDatabaseRole(): void {
        $this->login('Admin');$id=$this->accounts['Admin'];
        $this->send('POST','/api/auth/logout',[],204);$this->send('GET','/api/auth/me',null,401);
        $this->login('Admin');
        \App\Models\User::whereKey($id)->update(['role'=>'Client']);
        $this->send('DELETE','/api/clients/999999',null,403);
        self::assertSame('Client',$this->send('GET','/api/auth/me')['user']['role']);
        $this->send('POST','/api/auth/logout',[],204);$this->send('GET','/api/clients',null,401);
        $this->login('Admin');
        \App\Models\User::whereKey($id)->delete();
        $this->send('GET','/api/clients',null,401);
    }
}
