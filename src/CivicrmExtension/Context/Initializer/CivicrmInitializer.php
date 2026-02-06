<?php

namespace Skvare\CivicrmExtension\Context\Initializer;

use Skvare\CivicrmExtensions\Context\CivicrmContext;
use Behat\Behat\Context\Context;
use Behat\Behat\Context\Initializer\ContextInitializer;

class CivicrmInitializer implements ContextInitializer {
  
  private string $civicrmNotification;

  public function __construct(string $civicrm_notification) {
    $this->civicrmNotification = $civicrm_notification;
  }

  public function initializeContext(Context $context) {
    if (!$context instanceof CivicrmContext) {
      return;
    }

    $context->initializeConfig($this->civicrmNotification);
  }
}
