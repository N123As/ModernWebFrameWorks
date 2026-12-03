<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Repair;
use App\Models\Service;
use App\Support\Input;
use Illuminate\Database\QueryException;
use Illuminate\Http\{Request,JsonResponse};

class RepairController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(['data'=>Repair::orderBy('id')->get()]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $row=Repair::find($id);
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
        $row=Repair::find($id);
        if(!$row) return response()->json(['error'=>'Запис не знайдено'],404);
        return $this->save($request,$row);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $row=Repair::find($id);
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
     * @param Repair|null $row
     * @return JsonResponse
     */
    private function save(Request $request,?Repair $row): JsonResponse
    {
        try { $body=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return response()->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($body)) return response()->json(['error'=>'Потрібен JSON-об’єкт'],400);
        [$data,$errors]=Input::check((array)$body,config('catalog.repairs.fields'),$request->isMethod('PATCH'));
        if(array_key_exists('car_id',$data) && !Car::whereKey($data['car_id'])->exists()) $errors['car_id']=['Пов’язаний запис не знайдено'];
        if(array_key_exists('service_id',$data) && !Service::whereKey($data['service_id'])->exists()) $errors['service_id']=['Пов’язаний запис не знайдено'];
        if($errors) return response()->json(['errors'=>$errors],422);
        $new=$row===null;
        $row??=new Repair();
        $row->fill($data);
        try { $row->save(); }
        catch(QueryException $e) {
            if(!str_starts_with((string)$e->getCode(),'23')) throw $e;
            return response()->json(['error'=>'Зв’язок або унікальне значення змінилися'],409);
        }
        return response()->json(['data'=>$row->fresh()],$new?201:200);
    }
}
