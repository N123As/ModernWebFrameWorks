<?php

namespace App\Controller;

use App\Entity\Part;
use App\Support\Input;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,JsonResponse};
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/parts',name: 'parts_')]
class PartController extends AbstractController
{
    /**
     * @param EntityManagerInterface $em
     * @return void
     */
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * @return JsonResponse
     */
    #[Route('',name: 'list',methods: ['GET'])]
    public function index(): JsonResponse
    {
        $rows=$this->em->getRepository(Part::class)->findBy([],['id'=>'ASC']);
        return $this->json(['data'=>array_map(fn($row)=>$row->toArray(),$rows)]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'show',requirements: ['id'=>'\d+'],methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $row=$this->em->find(Part::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        return $this->json(['data'=>$row->toArray()]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('',name: 'create',methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        return $this->save($request,null);
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'update',requirements: ['id'=>'\d+'],methods: ['PUT','PATCH'])]
    public function update(int $id,Request $request): JsonResponse
    {
        $row=$this->em->find(Part::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        return $this->save($request,$row);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'delete',requirements: ['id'=>'\d+'],methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $row=$this->em->find(Part::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        try { $this->em->remove($row);$this->em->flush(); }
        catch(ForeignKeyConstraintViolationException) { return $this->json(['error'=>'Запис використовується в інших таблицях'],409); }
        return $this->json(null,204);
    }

    /**
     * @param Request $request
     * @param Part|null $row
     * @return JsonResponse
     */
    private function save(Request $request,?Part $row): JsonResponse
    {
        try { $body=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return $this->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($body)) return $this->json(['error'=>'Потрібен JSON-об’єкт'],400);
        $fields=(require $this->getParameter('kernel.project_dir').'/config/catalog.php')['parts']['fields'];
        [$data,$errors]=Input::check((array)$body,$fields,$request->isMethod('PATCH'));
        if(array_key_exists('code',$data) && $data['code']!==null) {
            $other=$this->em->getRepository(Part::class)->findOneBy(['code'=>$data['code']]);
            if($other && (!$row || $other->getId()!=$row->getId())) $errors['code']=['Таке значення вже існує'];
        }
        if($errors) return $this->json(['errors'=>$errors],422);
        $new=$row===null;
        $row??=new Part();
        if(array_key_exists('name',$data)) $row->setName($data['name']);
        if(array_key_exists('code',$data)) $row->setCode($data['code']);
        if(array_key_exists('price',$data)) $row->setPrice($data['price']);
        if(array_key_exists('stock',$data)) $row->setStock($data['stock']);
        try {
            if($new) $this->em->persist($row);
            $this->em->flush();
        } catch(ForeignKeyConstraintViolationException|UniqueConstraintViolationException) {
            return $this->json(['error'=>'Зв’язок або унікальне значення змінилися'],409);
        }
        return $this->json(['data'=>$row->toArray()],$new?201:200);
    }
}
