<?php

namespace App\Support;

class AuthInput
{
    /**
     * @param string $body
     * @return array
     */
    public static function read(string $body): array
    {
        try { $data=json_decode($body,false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return [null,['error'=>'Некоректний JSON'],400]; }
        if(!is_object($data)) return [null,['error'=>'Потрібен JSON-об’єкт'],400];
        $data=(array)$data;$errors=[];
        foreach($data as $key=>$value) if(!in_array($key,['email','password'],true)) $errors[$key]=['Невідоме поле'];
        if(!is_string($data['email']??null) || strlen($data['email'])>180 || !filter_var($data['email'],FILTER_VALIDATE_EMAIL)) $errors['email']=['Вкажіть email'];
        if(!is_string($data['password']??null) || $data['password']==='' || strlen($data['password'])>200) $errors['password']=['Вкажіть пароль'];
        if($errors) return [null,['errors'=>$errors],422];
        return [['email'=>strtolower(trim($data['email'])),'password'=>$data['password']],[],200];
    }
}
