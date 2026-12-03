<?php
namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request,JsonResponse};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AuthController extends AbstractController
{
    /**
     * @param Request $request
     * @param EntityManagerInterface $em
     * @param UserPasswordHasherInterface $hasher
     * @param ValidatorInterface $validator
     * @return JsonResponse
     */
    #[Route('/api/register',methods: ['POST'])]
    public function register(Request $request,EntityManagerInterface $em,UserPasswordHasherInterface $hasher,ValidatorInterface $validator): JsonResponse
    {
        try { $data=json_decode($request->getContent(),false,512,JSON_THROW_ON_ERROR); }
        catch(\JsonException) { return $this->json(['error'=>'Некоректний JSON'],400); }
        if(!is_object($data)) return $this->json(['error'=>'Потрібен JSON-об’єкт'],400);
        $data=(array)$data;$errors=[];
        foreach($data as $key=>$value) if(!in_array($key,['email','password','name'],true)) $errors[$key]=['Невідоме поле'];
        $email=is_string($data['email']??null)?strtolower(trim($data['email'])):'';
        $plain=$data['password']??null;
        $name=is_string($data['name']??$email)?trim($data['name']??$email):'';
        $user=(new User())->setName($name)->setEmail($email)->setRole('Client');
        if(!is_string($plain) || mb_strlen($plain)<8 || strlen($plain)>72) $errors['password']=['Пароль від 8 до 72 символів'];
        foreach($validator->validate($user) as $error) $errors[$error->getPropertyPath()][]=$error->getMessage();
        if($errors) return $this->json(['errors'=>$errors],422);
        $user->setPassword($hasher->hashPassword($user,$plain));
        try { $em->persist($user);$em->flush(); }
        catch(UniqueConstraintViolationException) { return $this->json(['error'=>'Email вже зареєстровано'],422); }
        return $this->json(['user'=>$user->toArray()],201);
    }

    /**
     * @return JsonResponse
     */
    #[Route('/api/me',methods: ['GET'])]
    public function me(): JsonResponse { return $this->json(['user'=>$this->getUser()->toArray()]); }
}
