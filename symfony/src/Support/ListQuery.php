<?php

namespace App\Support;

class ListQuery
{
    /**
     * @param array $query
     * @param array $fields
     * @return array
     */
    public static function read(array $query,array $fields): array
    {
        $fields=['id'=>['type'=>'ref']]+$fields;
        $filters=[];$errors=[];$page=1;$size=10;
        foreach($query as $key=>$value) {
            if($value===null) $value='';
            if(!is_string($value) && !is_int($value)) { $errors[$key]=['Потрібне одне значення'];continue; }
            $value=trim((string)$value);
            if(in_array($key,['page','itemsPerPage'],true)) {
                $max=$key=='page'?1000000:100;
                if(!preg_match('/^[1-9][0-9]*$/D',$value) || strlen($value)>7 || (int)$value>$max) $errors[$key]=['Вкажіть число від 1 до '.$max];
                elseif($key=='page') $page=(int)$value;
                else $size=(int)$value;
                continue;
            }
            $field=$key;$op='=';
            if(!isset($fields[$field]) && preg_match('/^(.+)_(min|max|null)$/D',$key,$match)) {
                $field=$match[1];$op=['min'=>'>=','max'=>'<=','null'=>'null'][$match[2]];
            }
            if(!isset($fields[$field])) { $errors[$key]=['Невідомий фільтр'];continue; }
            $rule=$fields[$field];$type=$rule['type'];
            if($op=='null') {
                if(!($rule['nullable']??false) || !in_array($value,['0','1'],true)) $errors[$key]=['Вкажіть 0 або 1 для поля, що може бути порожнім'];
                else $filters[]=['field'=>$field,'op'=>$value=='1'?'IS NULL':'IS NOT NULL','value'=>null];
                continue;
            }
            if($op!='=' && !in_array($type,['int','ref','money','date'],true)) { $errors[$key]=['Для цього поля діапазон недоступний'];continue; }
            if($value==='') continue;
            $valid=true;
            if(in_array($type,['int','ref'],true)) $valid=preg_match('/^[0-9]{1,10}$/D',$value) && (int)$value<=2147483647 && ($type!='ref' || (int)$value>0);
            elseif($type=='money') $valid=(bool)preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D',$value);
            elseif($type=='date') {
                $date=\DateTimeImmutable::createFromFormat('!Y-m-d',$value);
                $valid=$date && $date->format('Y-m-d')===$value && (int)substr($value,0,4)>=1000;
            } elseif($type=='enum') $valid=in_array($value,$rule['choices'],true);
            else {
                $valid=mb_strlen($value)<=1000;
                $op='LIKE';$value='%'.str_replace(['!','%','_'],['!!','!%','!_'],$value).'%';
            }
            if(!$valid) $errors[$key]=['Некоректне значення фільтра'];
            else $filters[]=['field'=>$field,'op'=>$op,'value'=>$value];
        }
        foreach($fields as $key=>$rule) {
            if(isset($query[$key.'_min'],$query[$key.'_max']) && !isset($errors[$key.'_min']) && !isset($errors[$key.'_max'])) {
                $min=$query[$key.'_min'];$max=$query[$key.'_max'];
                if(is_scalar($min) && is_scalar($max) && trim((string)$min)!=='' && trim((string)$max)!=='') {
                    $wrong=$rule['type']=='date'?strcmp((string)$min,(string)$max)>0:(float)$min>(float)$max;
                    if($wrong) $errors[$key.'_max']=['Верхня межа менша за нижню'];
                }
            }
        }
        return [$filters,$page,$size,$errors];
    }
}
