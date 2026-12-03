<?php

namespace App\Controller;

use App\Entity\Car;
use App\Entity\Client;
use App\Support\Input;
use App\Support\ListQuery;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,JsonResponse};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/cars',name: 'cars_')]
#[IsGranted('ROLE_CLIENT')]
class CarController extends AbstractController
{
    /**
     * @param EntityManagerInterface $em
     * @return void
     */
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('',name: 'list',methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $fields=(require $this->getParameter('kernel.project_dir').'/config/catalog.php')['cars']['fields'];
        [$filters,$page,$size,$errors]=ListQuery::read($request->query->all(),$fields);
        if($errors) return $this->json(['errors'=>$errors],422);
        $query=$this->em->getRepository(Car::class)->createQueryBuilder('e');
        $cols=['id'=>'e.id','client_id'=>'IDENTITY(e.client)','brand'=>'e.brand','model'=>'e.model','plate'=>'e.plate','year'=>'e.year','vin'=>'e.vin'];
        foreach($filters as $i=>$filter) {
            $field=$cols[$filter['field']];$op=$filter['op'];
            if(str_starts_with($op,'IS ')) $query->andWhere($field.' '.$op);
            else {
                $query->andWhere($field.' '.$op.' :f'.$i.($op=='LIKE'?" ESCAPE '!'":''));
                $query->setParameter('f'.$i,$filter['value']);
            }
        }
        $count=clone $query;
        $total=(int)$count->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();
        $rows=$query->orderBy('e.id','ASC')->setFirstResult(($page-1)*$size)->setMaxResults($size)->getQuery()->getResult();
        return $this->json(['data'=>array_map(fn($row)=>$row->toArray(),$rows),
            'meta'=>['page'=>$page,'itemsPerPage'=>$size,'total'=>$total,'lastPage'=>max(1,(int)ceil($total/$size))]]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'show',requirements: ['id'=>'\d+'],methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $row=$this->em->find(Car::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        return $this->json(['data'=>$row->toArray()]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('',name: 'create',methods: ['POST'])]
    #[IsGranted('ROLE_MANAGER')]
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
    #[IsGranted('ROLE_MANAGER')]
    public function update(int $id,Request $request): JsonResponse
    {
        $row=$this->em->find(Car::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        return $this->save($request,$row);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'delete',requirements: ['id'=>'\d+'],methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(int $id): JsonResponse
    {
        $row=$this->em->find(Car::class,$id);
        if(!$row) return $this->json(['error'=>'Запис не знайдено'],404);
        try { $this->em->remove($row);$this->em->flush(); }
        catch(ForeignKeyConstraintViolationException) { return $this->json(['error'=>'Запис використовується в інших таблицях'],409); }
        return $this->json(null,204);
    }

    /**
     * @param Request $request
     * @param Car|null $row
     * @return JsonResponse
     */
    private function save(Request $request,?Car $row): JsonResponse
    {
        try { $body=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return $this->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($body)) return $this->json(['error'=>'Потрібен JSON-об’єкт'],400);
        $fields=(require $this->getParameter('kernel.project_dir').'/config/catalog.php')['cars']['fields'];
        [$data,$errors]=Input::check((array)$body,$fields,$request->isMethod('PATCH'));
        $client=$row?->getClient();
        if(array_key_exists('client_id',$data)) {
            $client=$this->em->find(Client::class,$data['client_id']);
            if(!$client) $errors['client_id']=['Пов’язаний запис не знайдено'];
        }
        if(array_key_exists('plate',$data) && $data['plate']!==null) {
            $other=$this->em->getRepository(Car::class)->findOneBy(['plate'=>$data['plate']]);
            if($other && (!$row || $other->getId()!=$row->getId())) $errors['plate']=['Таке значення вже існує'];
        }
        if(array_key_exists('vin',$data) && $data['vin']!==null) {
            $other=$this->em->getRepository(Car::class)->findOneBy(['vin'=>$data['vin']]);
            if($other && (!$row || $other->getId()!=$row->getId())) $errors['vin']=['Таке значення вже існує'];
        }
        if($errors) return $this->json(['errors'=>$errors],422);
        $new=$row===null;
        $row??=new Car();
        if(array_key_exists('client_id',$data)) $row->setClient($client);
        if(array_key_exists('brand',$data)) $row->setBrand($data['brand']);
        if(array_key_exists('model',$data)) $row->setModel($data['model']);
        if(array_key_exists('plate',$data)) $row->setPlate($data['plate']);
        if(array_key_exists('year',$data)) $row->setYear($data['year']);
        if(array_key_exists('vin',$data)) $row->setVin($data['vin']);
        try {
            if($new) $this->em->persist($row);
            $this->em->flush();
        } catch(ForeignKeyConstraintViolationException|UniqueConstraintViolationException) {
            return $this->json(['error'=>'Зв’язок або унікальне значення змінилися'],409);
        }
        return $this->json(['data'=>$row->toArray()],$new?201:200);
    }
}
