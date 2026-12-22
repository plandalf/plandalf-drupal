<?php

namespace Drupal\plandalf;

use Drupal\Core\Cache\CacheTagsInvalidatorInterface;
use Drupal\Core\Config\ConfigCrudEvent;
use Drupal\Core\Config\ConfigEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Expires Drupal's library and aggregate metadata when the host changes.
 */
final class LibraryInvalidator implements EventSubscriberInterface {

  public function __construct(
    private readonly CacheTagsInvalidatorInterface $invalidator,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [ConfigEvents::SAVE => 'onSave'];
  }

  /**
   * Handles both form saves and configuration imports.
   */
  public function onSave(ConfigCrudEvent $event): void {
    if ($event->getConfig()->getName() === 'plandalf.settings' && $event->isChanged('host')) {
      $this->invalidator->invalidateTags(['library_info']);
    }
  }

}
