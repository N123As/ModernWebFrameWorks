<?php

namespace App\Support;

class Input
{
    /**
     * @param array $body
     * @param array $fields
     * @param bool $partial
     * @return array
     */
    public static function check(array $body,array $fields,bool $partial): array
    {
        $data=[];$errors=[];
        if(!$body) $errors['body']=['Передайте дані запису'];
        foreach(array_diff(array_keys($body),array_keys($fields)) as $key) $errors[$key]=['Невідоме поле'];
        foreach($fields as $key=>$rule) {
            if(!array_key_exists($key,$body)) {
                if(!$partial && ($rule['required']??false)) $errors[$key]=['Обов’язкове поле'];
                elseif(!$partial && array_key_exists('default',$rule)) $data[$key]=$rule['default'];
                continue;
            }
            $value=$body[$key];
            if(is_string($value)) $value=trim($value);
            if(($rule['nullable']??false) && ($value===null || $value==='')) { $data[$key]=null;continue; }
            $ok=true;
            switch($rule['type']) {
                case 'text':
                    $ok=is_string($value) && mb_strlen($value)>=($rule['min']??0) && mb_strlen($value)<=($rule['max']??1000);
                    break;
                case 'phone':
                    $ok=is_string($value) && preg_match('/^\+?[0-9]{7,15}$/',$value);
                    break;
                case 'email':
                    $ok=is_string($value) && mb_strlen($value)<=120 && filter_var($value,FILTER_VALIDATE_EMAIL)!==false;
                    break;
                case 'vin':
                    if(is_string($value)) $value=strtoupper($value);
                    $ok=is_string($value) && preg_match('/^[A-HJ-NPR-Z0-9]{17}$/',$value);
                    break;
                case 'plate':
                    if(is_string($value)) $value=mb_strtoupper($value);
                    $ok=is_string($value) && preg_match('/^[\p{L}0-9 -]{3,15}$/u',$value);
                    break;
                case 'code':
                    if(is_string($value)) $value=strtoupper($value);
                    $ok=is_string($value) && preg_match('/^[A-Z0-9_-]{2,40}$/',$value);
                    break;
                case 'money':
                    $ok=(is_string($value)||is_int($value)||is_float($value)) && preg_match('/^\d{1,8}(\.\d{1,2})?$/',(string)$value) && (float)$value>0;
                    if($ok) $value=number_format((float)$value,2,'.','');
                    break;
                case 'int':
                case 'ref':
                    $ok=(is_int($value)||(is_string($value)&&ctype_digit($value))) && (int)$value>=($rule['min']??1) && (int)$value<=($rule['max']??2147483647);
                    if($ok) $value=(int)$value;
                    break;
                case 'date':
                    $date=is_string($value)?\DateTimeImmutable::createFromFormat('!Y-m-d',$value):false;
                    $ok=$date && $date->format('Y-m-d')===$value;
                    break;
                case 'enum':
                    $ok=in_array($value,$rule['choices'],true);
                    break;
            }
            if(!$ok) $errors[$key]=['Некоректне значення поля'];
            else $data[$key]=$value;
        }
        return [$data,$errors];
    }
}
