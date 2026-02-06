<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Behat\Tester\Exception\PendingException;
use Behat\Step\Given;

class CivicrmContext implements RawMinkContext {

  private string $civicrmNotification;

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

}
