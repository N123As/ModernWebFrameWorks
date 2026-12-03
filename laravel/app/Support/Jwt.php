<?php

namespace App\Support;

use Firebase\JWT\JWT as Token;
use Firebase\JWT\Key;

class Jwt
{
    /**
     * @param string $secret
     * @param string $issuer
     * @return void
     */
    public function __construct(private string $secret,private string $issuer)
    {
        if(strlen($secret)<64) throw new \RuntimeException('Run scripts/Setup-Database.ps1 to generate JWT_SECRET');
    }

    /**
     * @param int $id
     * @param int $version
     * @return string
     */
    public function issue(int $id,int $version): string
    {
        $now=time();
        return Token::encode(['iss'=>$this->issuer,'sub'=>(string)$id,'iat'=>$now,'nbf'=>$now,'exp'=>$now+3600,'jti'=>bin2hex(random_bytes(16)),'ver'=>$version],$this->secret,'HS256');
    }

    /**
     * @param string $token
     * @return object
     */
    public function read(string $token): object
    {
        $data=Token::decode($token,new Key($this->secret,'HS256'));
        if(($data->iss??null)!==$this->issuer || !is_string($data->sub??null) || !preg_match('/^[1-9][0-9]{0,9}$/D',$data->sub)
            || !is_int($data->ver??null) || $data->ver<0 || !is_int($data->exp??null) || !is_int($data->iat??null)
            || !is_int($data->nbf??null) || $data->exp<=$data->iat || $data->exp-$data->iat>3600
            || !is_string($data->jti??null) || !preg_match('/^[a-f0-9]{32}$/D',$data->jti)) throw new \UnexpectedValueException('Invalid token claims');
        return $data;
    }
}
