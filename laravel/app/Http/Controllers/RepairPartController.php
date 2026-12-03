<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Repair;
use App\Models\RepairPart;
use App\Support\Input;
use App\Support\ListQuery;
use Illuminate\Database\QueryException;
use Illuminate\Http\{Request,JsonResponse};

class RepairPartController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        [$filters,$page,$size,$errors]=ListQuery::read($request->query(),config('catalog.repair_parts.fields'));
        if($errors) return response()->json(['errors'=>$errors],422);
        $query=RepairPart::query();
        foreach($filters as $filter) {
            $key=$filter['field'];$op=$filter['op'];
            if($op=='IS NULL') $query->whereNull($key);
            elseif($op=='IS NOT NULL') $query->whereNotNull($key);
            elseif($op=='LIKE') $query->whereRaw('`'.$key."` LIKE ? ESCAPE '!'",[$filter['value']]);
            else $query->where($key,$op,$filter['value']);
        }
        $rows=$query->orderBy('id')->paginate($size,['*'],'page',$page);
        return response()->json(['data'=>$rows->items(),
            'meta'=>['page'=>$rows->currentPage(),'itemsPerPage'=>$size,'total'=>$rows->total(),'lastPage'=>$rows->lastPage()]]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $row=RepairPart::find($id);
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
        $row=RepairPart::find($id);
        if(!$row) return response()->json(['error'=>'Запис не знайдено'],404);
        return $this->save($request,$row);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $row=RepairPart::find($id);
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
     * @param RepairPart|null $row
     * @return JsonResponse
     */
    private function save(Request $request,?RepairPart $row): JsonResponse
    {
        try { $body=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return response()->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($body)) return response()->json(['error'=>'Потрібен JSON-об’єкт'],400);
        [$data,$errors]=Input::check((array)$body,config('catalog.repair_parts.fields'),$request->isMethod('PATCH'));
        if(array_key_exists('repair_id',$data) && !Repair::whereKey($data['repair_id'])->exists()) $errors['repair_id']=['Пов’язаний запис не знайдено'];
        if(array_key_exists('part_id',$data) && !Part::whereKey($data['part_id'])->exists()) $errors['part_id']=['Пов’язаний запис не знайдено'];
        if(!$errors) {
            $other=RepairPart::where('repair_id',$data['repair_id']??$row?->repair_id)->where('part_id',$data['part_id']??$row?->part_id)->first();
            if($other && (!$row || $other->id!=$row->id)) $errors['part_id']=['Запчастина вже є в ремонті'];
        }
        if($errors) return response()->json(['errors'=>$errors],422);
        $new=$row===null;
        $row??=new RepairPart();
        $row->fill($data);
        try { $row->save(); }
        catch(QueryException $e) {
            if(!str_starts_with((string)$e->getCode(),'23')) throw $e;
            return response()->json(['error'=>'Зв’язок або унікальне значення змінилися'],409);
        }
        return response()->json(['data'=>$row->fresh()],$new?201:200);
    }
}
