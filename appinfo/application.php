<?php

declare(strict_types=1);

namespace OCA\YandexTelemost\AppInfo;

use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\EventDispatcher\IEventDispatcher;
use OCA\Calendar\Event\NewEventFormRenderEvent;

class Application extends App implements IBootstrap {
    public function __construct() {
        parent::__construct('yandextelemost');
    }

    public function register(IRegistrationContext $context): void {
        $context->registerEventListener(
            \OCA\Calendar\Controller\ViewController::EVENT_NEW_FORM_RENDER,
            \OCA\YandexTelemost\Listener\NewEventFormListener::class
        );
    }

    public function boot(IBootContext $context): void {}
}