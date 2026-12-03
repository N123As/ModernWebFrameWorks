<?php
namespace App\EventListener;

use App\Entity\{User,RefreshToken};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Event\LogoutEvent;

class LogoutListener
{
    /**
     * @param EntityManagerInterface $em
     * @return void
     */
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * @param LogoutEvent $event
     * @return void
     */
    #[AsEventListener(event: LogoutEvent::class,priority: -256)]
    public function logout(LogoutEvent $event): void
    {
        $user=$event->getToken()?->getUser();
        if(!$user instanceof User) { $event->setResponse(new JsonResponse(['error'=>'Потрібен вхід'],401));return; }
        $user->revoke();
        foreach($this->em->getRepository(RefreshToken::class)->findBy(['username'=>$user->getUserIdentifier()]) as $token) $this->em->remove($token);
        $this->em->flush();
        $event->setResponse(new JsonResponse(null,204));
    }
}
