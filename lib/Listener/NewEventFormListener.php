<?php

declare(strict_types=1);

namespace OCA\YandexTelemost\Listener;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCA\Calendar\Event\NewEventFormRenderEvent;
use OCP\Util;

class NewEventFormListener implements IEventListener {
    public function handle(Event $event): void {
        if (!$event instanceof NewEventFormRenderEvent) {
            return;
        }

        Util::addScript('yandextelemost', 'main');
        Util::addStyle('yandextelemost', 'style');
    }
}