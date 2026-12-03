<?php
namespace App\Security;
use Symfony\Component\HttpFoundation\{Request,JsonResponse,Response};
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;
class DeniedHandler implements AccessDeniedHandlerInterface
{
    /**
     * @param Request $request
     * @param AccessDeniedException $exception
     * @return Response|null
     */
    public function handle(Request $request,AccessDeniedException $exception): ?Response { return new JsonResponse(['error'=>'Недостатньо прав'],403); }
}
