<?php declare(strict_types=1);

namespace Nova\NovaTheme\Controller;

use Nova\NovaTheme\Customer\RememberLoginService;
use Shopware\Core\PlatformRequest;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Controller\StorefrontController;
use Shopware\Storefront\Framework\Routing\StorefrontRouteScope;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/** „Angemeldet bleiben“: vom Theme-JavaScript aufgerufen, wenn das Merk-Cookie da ist. */
#[Route(defaults: [PlatformRequest::ATTRIBUTE_ROUTE_SCOPE => [StorefrontRouteScope::ID]])]
class RememberLoginController extends StorefrontController
{
    public function __construct(private readonly RememberLoginService $service)
    {
    }

    #[Route(path: '/nova/remember-login', name: 'frontend.nova.remember-login', defaults: ['XmlHttpRequest' => true], methods: [Request::METHOD_POST])]
    public function login(Request $request, SalesChannelContext $context): JsonResponse
    {
        return new JsonResponse(['reload' => $this->service->login($request, $context)]);
    }
}
