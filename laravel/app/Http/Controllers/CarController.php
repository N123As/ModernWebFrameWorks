<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Client;
use App\Support\Input;
use Illuminate\Database\QueryException;
use Illuminate\Http\{Request,JsonResponse};

class CarController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(['data'=>Car::orderBy('id')->get()]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $row=Car::find($id);
        if(!$row) return response()->json(['error'=>'Запис не знайдено'],404);
        return response()->json(['data'=>$row]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        return $this->save($request,null);
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function update(int $id,Request $request): JsonResponse
    {
        $row=Car::find($id);
        if(!$row) return response()->json(['error'=>'Запис не знайдено'],404);
        return $this->save($request,$row);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $row=Car::find($id);
        if(!$row) return response()->json(['error'=>'Запис не знайдено'],404);
        try { $row->delete(); }
        catch(QueryException $e) {
            if(!str_starts_with((string)$e->getCode(),'23')) throw $e;
            return response()->json(['error'=>'Запис використовується в інших таблицях'],409);
        }
        return response()->json(null,204);
    }

    /**
     * @param Request $request
     * @param Car|null $row
     * @return JsonResponse
     */
    private function save(Request $request,?Car $row): JsonResponse
    {
        try { $body=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return response()->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($body)) return response()->json(['error'=>'Потрібен JSON-об’єкт'],400);
        [$data,$errors]=Input::check((array)$body,config('catalog.cars.fields'),$request->isMethod('PATCH'));
        if(array_key_exists('client_id',$data) && !Client::whereKey($data['client_id'])->exists()) $errors['client_id']=['Пов’язаний запис не знайдено'];
        if(array_key_exists('plate',$data) && $data['plate']!==null) {
            $other=Car::where('plate',$data['plate'])->first();
            if($other && (!$row || $other->id!=$row->id)) $errors['plate']=['Таке значення вже існує'];
        }
        if(array_key_exists('vin',$data) && $data['vin']!==null) {
            $other=Car::where('vin',$data['vin'])->first();
            if($other && (!$row || $other->id!=$row->id)) $errors['vin']=['Таке значення вже існує'];
        }
        if($errors) return response()->json(['errors'=>$errors],422);
        $new=$row===null;
        $row??=new Car();
        $row->fill($data);
        try { $row->save(); }
        catch(QueryException $e) {
            if(!str_starts_with((string)$e->getCode(),'23')) throw $e;
            return response()->json(['error'=>'Зв’язок або унікальне значення змінилися'],409);
        }
        return response()->json(['data'=>$row->fresh()],$new?201:200);
    }
}
