<?php
namespace App\EventListener;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Events;
use Lexik\Bundle\JWTAuthenticationBundle\Event\{JWTCreatedEvent,JWTDecodedEvent,AuthenticationSuccessEvent};
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class JwtListener
{
    /**
     * @param EntityManagerInterface $em
     * @return void
     */
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * @param JWTCreatedEvent $event
     * @return void
     */
    #[AsEventListener(event: Events::JWT_CREATED)]
    public function created(JWTCreatedEvent $event): void
    {
        $user=$event->getUser();
        if(!$user instanceof User) return;
        $data=$event->getData();$data['id']=$user->getId();$data['ver']=$user->getTokenVersion();$data['iss']='garage-lab5-symfony';
        $event->setData($data);
    }

    /**
     * @param JWTDecodedEvent $event
     * @return void
     */
    #[AsEventListener(event: Events::JWT_DECODED)]
    public function decoded(JWTDecodedEvent $event): void
    {
        $data=$event->getPayload();
        if(($data['iss']??null)!=='garage-lab5-symfony' || !is_string($data['email']??null) || !is_int($data['ver']??null) || !is_int($data['exp']??null) || !is_int($data['iat']??null)) { $event->markAsInvalid();return; }
        $user=$this->em->getRepository(User::class)->findOneBy(['email'=>$data['email']]);
        if(!$user || $user->getTokenVersion()!==$data['ver']) $event->markAsInvalid();
    }

    /**
     * @param AuthenticationSuccessEvent $event
     * @return void
     */
    #[AsEventListener(event: Events::AUTHENTICATION_SUCCESS,priority: -128)]
    public function success(AuthenticationSuccessEvent $event): void
    {
        $user=$event->getUser();
        if(!$user instanceof User) return;
        $data=$event->getData();$data['user']=$user->toArray();$data['tokenType']='Bearer';$data['expiresIn']=900;
        $event->setData($data);
    }
}
