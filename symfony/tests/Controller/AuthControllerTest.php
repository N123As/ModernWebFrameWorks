<?php
namespace App\Tests\Controller;
class AuthControllerTest extends \App\Tests\DbTestCase
{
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
        $this->client->setServerParameter('HTTP_AUTHORIZATION',$this->token?'Bearer '.$this->token:'');
        $this->client->jsonRequest($method,$url,$data??[]);self::assertResponseStatusCodeSame($code);
        $text=$this->client->getResponse()->getContent();return $text?json_decode($text,true,512,JSON_THROW_ON_ERROR):[];
    }
    /**
     * @param string $role
     * @return int
     */
    private function account(string $role): int {
        if(isset($this->accounts[$role])) return $this->accounts[$role];
        $em=static::getContainer()->get(\Doctrine\ORM\EntityManagerInterface::class);
        $user=(new \App\Entity\User())->setName($role)->setEmail(strtolower($role).'@auth.test')->setRole($role)->setPassword(password_hash('test-password-5',PASSWORD_BCRYPT,['cost'=>4]));
        $em->persist($user);$em->flush();$id=$user->getId();
        return $this->accounts[$role]=$id;
    }
    /**
     * @param string $role
     * @return string
     */
    private function login(string $role): string {
        $this->account($role);
        $body=$this->send('POST','/api/login',['email'=>strtolower($role).'@auth.test','password'=>'test-password-5']);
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
        $this->login('Client');$body=$this->send('GET','/api/me');
        self::assertSame(['id','name','email','role'],array_keys($body['user']));
        self::assertSame('Client',$body['user']['role']);
        $this->send('POST','/api/login',['email'=>'client@auth.test','password'=>'wrong'],401);
        $this->send('POST','/api/login',['email'=>'missing@auth.test','password'=>'wrong'],401);
        $this->send('POST','/api/login',[],400);
        $this->send('POST','/api/login',['email'=>'','password'=>''],401);
        $body=$this->send('POST','/api/login',['email'=>'client@auth.test','password'=>'test-password-5','role'=>'Admin']);
        self::assertSame('Client',$body['user']['role']);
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
        $this->send('GET','/api/me',null,401);$this->send('POST','/api/logout',null,401);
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
        $valid=$this->login('Admin');$now=time();
        $encoder=static::getContainer()->get(\Lexik\Bundle\JWTAuthenticationBundle\Encoder\JWTEncoderInterface::class);
        $base=$encoder->decode($valid);$bad=['broken','a.b.c'];
        $b64=fn($text)=>rtrim(strtr(base64_encode($text),'+/','-_'),'=');
        $file=static::getContainer()->getParameter('kernel.project_dir').'/config/jwt/test/private.pem';
        $key=openssl_pkey_get_private(file_get_contents($file),$_ENV['JWT_PASSPHRASE']);
        $make=function(array $data) use($b64,$key): string {
            $text=$b64('{"alg":"RS256","typ":"JWT"}').'.'.$b64(json_encode($data));
            self::assertTrue(openssl_sign($text,$signature,$key,OPENSSL_ALGO_SHA256));
            return $text.'.'.$b64($signature);
        };
        $parts=explode('.',$valid);$parts[2]=($parts[2][0]=='a'?'b':'a').substr($parts[2],1);$bad[]=implode('.',$parts);
        foreach([
            ['iss'=>'other-app'],['email'=>'missing@auth.test'],['ver'=>9],
            ['iat'=>$now-1900,'nbf'=>$now-1900,'exp'=>$now-100],
            ['iat'=>$now+100,'nbf'=>$now+100,'exp'=>$now+1000],['ver'=>'0'],
        ] as $changes) $bad[]=$make(array_replace($base,$changes));
        foreach(['email','ver','exp'] as $key) { $data=$base;unset($data[$key]);$bad[]=$make($data); }
        $b64=fn($text)=>rtrim(strtr(base64_encode($text),'+/','-_'),'=');
        $body=$b64(json_encode($base));
        $header=$b64('{"alg":"HS256"}');
        $bad[]=$header.'.'.$body.'.'.$b64(hash_hmac('sha256',$header.'.'.$body,str_repeat('x',64),true));
        $bad[]=$b64('{"alg":"none"}').'.'.$body.'.';
        foreach($bad as $token) { $this->token=$token;$this->send('GET','/api/clients',null,401); }
        $this->token=$valid;$this->send('GET','/api/clients');
        self::assertSame('RS256',json_decode(base64_decode(strtr(explode('.',$valid)[0],'-_','+/')),true)['alg']);
    }
    /**
     * @return void
     */
    public function testLogoutRevocationAndCurrentDatabaseRole(): void {
        $this->login('Admin');$id=$this->accounts['Admin'];
        $this->send('POST','/api/logout',[],204);$this->send('GET','/api/me',null,401);
        $this->login('Admin');
        $em=static::getContainer()->get(\Doctrine\ORM\EntityManagerInterface::class);
        $em->getConnection()->executeStatement('UPDATE users SET role=? WHERE id=?',['Client',$id]);$em->clear();
        $this->send('DELETE','/api/clients/999999',null,403);
        self::assertSame('Client',$this->send('GET','/api/me')['user']['role']);
        $this->send('POST','/api/logout',[],204);$this->send('GET','/api/clients',null,401);
        $this->login('Admin');
        $em=static::getContainer()->get(\Doctrine\ORM\EntityManagerInterface::class);
        $em->getConnection()->executeStatement('DELETE FROM users WHERE id=?',[$id]);$em->clear();
        $this->send('GET','/api/clients',null,401);
    }

    /**
     * @return void
     */
    public function testRegistrationCannotCreateAnAdmin(): void {
        $this->token='';
        $data=['email'=>'new@auth.test','password'=>'password-123','name'=>'Новий клієнт'];
        $this->send('POST','/api/register',$data+['role'=>'Admin'],422);
        $this->send('POST','/api/register',array_replace($data,['password'=>'абвг']),422);
        $body=$this->send('POST','/api/register',$data,201);
        self::assertSame('Client',$body['user']['role']);
        $this->send('POST','/api/register',$data,422);
        $body=$this->send('POST','/api/login',['email'=>$data['email'],'password'=>$data['password']]);
        $this->token=$body['token'];$this->send('DELETE','/api/clients/999999',null,403);
    }

    /**
     * @return void
     */
    public function testRefreshRotationAndLogout(): void {
        $this->account('Client');$this->token='';
        $body=$this->send('POST','/api/login',['email'=>'client@auth.test','password'=>'test-password-5']);
        $first=$body['refresh_token'];
        $next=$this->send('POST','/api/token/refresh',['refresh_token'=>$first]);
        self::assertNotSame($first,$next['refresh_token']);
        self::assertSame('Client',$next['user']['role']);
        $this->send('POST','/api/token/refresh',['refresh_token'=>$first],401);
        $this->token=$next['token'];$this->send('GET','/api/me');
        $this->send('POST','/api/logout',['refresh_token'=>$next['refresh_token']],204);
        $this->send('GET','/api/me',null,401);
        $this->token='';$this->send('POST','/api/token/refresh',['refresh_token'=>$next['refresh_token']],401);
    }
}
