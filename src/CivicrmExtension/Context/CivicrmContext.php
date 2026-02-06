<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Behat\Tester\Exception\PendingException;
use Behat\MinkExtension\Context\RawMinkContext;
use Behat\Step\Given;

class CivicrmContext extends RawMinkContext {

  private string $civicrmNotification;

  /**
   * Initializes context.
   */
  public function __construct() {
    // TODO: Rely on Drupal for now.
    \Drupal::service('civicrm')->initialize();
  }

  /**
   * {@inheritdoc}
   */
  public function initializeConfig(string $civicrm_notification) {
    $this->civicrmNotification = $civicrm_notification;
  }

  #[Given('I say Hello World')]
  public function helloWorld() {
    throw new PendingException('Test');
  }

  /**
   * Manual teardown of entity created from the UI.
   */
  #[Then('delete the :entity with :property :value')]
  public function deleteCivicrmEntity($entity, $property, $value): void {
    civicrm_api4($entity, 'delete', [
      'where' => [
        [$property, '=', $value],
      ],
      'checkPermissions' => FALSE,
    ]);
  }

}
