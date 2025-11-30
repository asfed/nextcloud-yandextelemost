<?php

declare(strict_types=1);

namespace OCA\YandexTelemost\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\JSONResponse;
use OCP\IRequest;
use OCA\YandexTelemost\Service\TelemostService;

class PageController extends Controller {
    private TelemostService $service;

    public function __construct(string $appName, IRequest $request, TelemostService $service) {
        parent::__construct($appName, $request);
        $this->service = $service;
    }

    /**
     * @NoCSRFRequired
     * @NoAdminRequired
     */
    public function create(string $title = ''): JSONResponse {
        try {
            $link = $this->service->createConference($title ?: null);
            return new JSONResponse(['link' => $link]);
        } catch (\Exception $e) {
            return new JSONResponse(['error' => $e->getMessage()], 500);
        }
    }
}