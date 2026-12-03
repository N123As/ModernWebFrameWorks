<?php

namespace App\Controller;

use App\Entity\Service;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/services',name: 'services_')]
class ServiceController extends AbstractController
{
    /**
     * @param ServiceRepository $repo
     * @return JsonResponse
     */
    #[Route('',name: 'list',methods: ['GET'])]
    public function index(ServiceRepository $repo): JsonResponse
    {
        $items=array_map(fn(Service $service)=>$service->toArray(),$repo->findBy([],['id'=>'ASC']));
        return $this->json(['data'=>$items]);
    }

    /**
     * @param int $id
     * @param ServiceRepository $repo
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'show',requirements: ['id'=>'\d+'],methods: ['GET'])]
    public function show(int $id,ServiceRepository $repo): JsonResponse
    {
        $service=$repo->find($id);
        if(!$service) return $this->json(['error'=>'Послугу не знайдено'],404);
        return $this->json(['data'=>$service->toArray()]);
    }

    /**
     * @param Request $request
     * @param EntityManagerInterface $em
     * @return JsonResponse
     */
    #[Route('',name: 'create',methods: ['POST'])]
    public function create(Request $request,EntityManagerInterface $em): JsonResponse
    {
        $data=$this->body($request);
        if($data instanceof JsonResponse) return $data;
        $errors=$this->check($data,false);
        if($errors) return $this->json(['errors'=>$errors],422);

        $service=new Service();
        $this->fill($service,$data);
        $em->persist($service);
        $em->flush();
        return $this->json(['data'=>$service->toArray()],201);
    }

    /**
     * @param int $id
     * @param Request $request
     * @param ServiceRepository $repo
     * @param EntityManagerInterface $em
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'update',requirements: ['id'=>'\d+'],methods: ['PUT','PATCH'])]
    public function update(int $id,Request $request,ServiceRepository $repo,EntityManagerInterface $em): JsonResponse
    {
        $service=$repo->find($id);
        if(!$service) return $this->json(['error'=>'Послугу не знайдено'],404);
        $data=$this->body($request);
        if($data instanceof JsonResponse) return $data;
        $errors=$this->check($data,$request->isMethod('PATCH'));
        if($errors) return $this->json(['errors'=>$errors],422);

        $this->fill($service,$data);
        $em->flush();
        return $this->json(['data'=>$service->toArray()]);
    }

    /**
     * @param int $id
     * @param ServiceRepository $repo
     * @param EntityManagerInterface $em
     * @return JsonResponse
     */
    #[Route('/{id}',name: 'delete',requirements: ['id'=>'\d+'],methods: ['DELETE'])]
    public function delete(int $id,ServiceRepository $repo,EntityManagerInterface $em): JsonResponse
    {
        $service=$repo->find($id);
        if(!$service) return $this->json(['error'=>'Послугу не знайдено'],404);
        $em->remove($service);
        $em->flush();
        return $this->json(null,204);
    }

    /**
     * @param Request $request
     * @return array|JsonResponse
     */
    private function body(Request $request): array|JsonResponse
    {
        try { $data=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return $this->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($data)) return $this->json(['error'=>'Потрібен JSON-об’єкт'],400);
        return (array)$data;
    }

    /**
     * @param array $data
     * @param bool $partial
     * @return array
     */
    private function check(array $data,bool $partial): array
    {
        $errors=[];
        if(!$data) $errors['body']=['Передайте дані послуги'];
        foreach(array_diff(array_keys($data),['name','description','price','duration']) as $key) {
            $errors[$key]=['Невідоме поле'];
        }
        foreach(['name','price','duration'] as $key) {
            if(!$partial && !array_key_exists($key,$data)) $errors[$key]=['Обов’язкове поле'];
        }
        if(array_key_exists('name',$data) && (!is_string($data['name']) || mb_strlen(trim($data['name']))<3 || mb_strlen(trim($data['name']))>100)) {
            $errors['name']=['Назва має містити від 3 до 100 символів'];
        }
        if(array_key_exists('description',$data) && (!is_string($data['description']) || mb_strlen($data['description'])>1000)) {
            $errors['description']=['Опис має бути текстом до 1000 символів'];
        }
        if(array_key_exists('price',$data)) {
            $price=$data['price'];
            if((!is_string($price) && !is_int($price) && !is_float($price)) || !preg_match('/^\d{1,8}(\.\d{1,2})?$/',(string)$price) || (float)$price<=0) {
                $errors['price']=['Ціна: від 0.01 до 99999999.99, до 2 знаків після крапки'];
            }
        }
        if(array_key_exists('duration',$data)) {
            $time=$data['duration'];
            if((!is_int($time) && !(is_string($time) && ctype_digit($time))) || (int)$time<1 || (int)$time>1440) {
                $errors['duration']=['Тривалість: ціле число від 1 до 1440 хвилин'];
            }
        }
        return $errors;
    }

    /**
     * @param Service $service
     * @param array $data
     * @return void
     */
    private function fill(Service $service,array $data): void
    {
        if(array_key_exists('name',$data)) $service->setName(trim($data['name']));
        if(array_key_exists('description',$data)) $service->setDescription(trim($data['description']));
        if(array_key_exists('price',$data)) $service->setPrice(number_format((float)$data['price'],2,'.',''));
        if(array_key_exists('duration',$data)) $service->setDuration((int)$data['duration']);
    }
}
