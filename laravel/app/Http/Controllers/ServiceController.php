<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json(['data'=>Service::orderBy('id')->get()]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $service=Service::find($id);
        if(!$service) return response()->json(['error'=>'Послугу не знайдено'],404);
        return response()->json(['data'=>$service]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $data=$this->body($request);
        if($data instanceof JsonResponse) return $data;
        $errors=$this->check($data,false);
        if($errors) return response()->json(['errors'=>$errors],422);
        $data=$this->clean($data);
        $service=Service::create($data);
        return response()->json(['data'=>$service->fresh()],201);
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function update(int $id,Request $request): JsonResponse
    {
        $service=Service::find($id);
        if(!$service) return response()->json(['error'=>'Послугу не знайдено'],404);
        $data=$this->body($request);
        if($data instanceof JsonResponse) return $data;
        $errors=$this->check($data,$request->isMethod('PATCH'));
        if($errors) return response()->json(['errors'=>$errors],422);
        $service->update($this->clean($data));
        return response()->json(['data'=>$service->fresh()]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $service=Service::find($id);
        if(!$service) return response()->json(['error'=>'Послугу не знайдено'],404);
        $service->delete();
        return response()->json(null,204);
    }

    /**
     * @param Request $request
     * @return array|JsonResponse
     */
    private function body(Request $request): array|JsonResponse
    {
        try { $data=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return response()->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($data)) return response()->json(['error'=>'Потрібен JSON-об’єкт'],400);
        return (array)$data;
    }

    /**
     * @param array $data
     * @param bool $partial
     * @return array
     */
    private function check(array $data,bool $partial): array
    {
        $required=$partial?'sometimes':'required';
        $check=Validator::make($data,[
            'name'=>[$required,'string','min:3','max:100'],
            'description'=>['sometimes','string','max:1000'],
            'price'=>[$required,'numeric','min:0.01','max:99999999.99','regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'duration'=>[$required,'integer','min:1','max:1440'],
        ],[
            'required'=>'Обов’язкове поле',
            'name.min'=>'Назва має містити від 3 до 100 символів',
            'name.max'=>'Назва має містити від 3 до 100 символів',
            'price.*'=>'Ціна: від 0.01 до 99999999.99, до 2 знаків після крапки',
            'duration.*'=>'Тривалість: ціле число від 1 до 1440 хвилин',
        ]);
        $errors=$check->errors()->toArray();
        if(!$data) $errors['body']=['Передайте дані послуги'];
        foreach(array_diff(array_keys($data),['name','description','price','duration']) as $key) {
            $errors[$key]=['Невідоме поле'];
        }
        if(array_key_exists('name',$data) && is_string($data['name']) && mb_strlen(trim($data['name']))<3) $errors['name']=['Назва має містити від 3 до 100 символів'];
        return $errors;
    }

    /**
     * @param array $data
     * @return array
     */
    private function clean(array $data): array
    {
        if(isset($data['name'])) $data['name']=trim($data['name']);
        if(isset($data['description'])) $data['description']=trim($data['description']);
        if(isset($data['price'])) $data['price']=number_format((float)$data['price'],2,'.','');
        if(isset($data['duration'])) $data['duration']=(int)$data['duration'];
        return $data;
    }
}


