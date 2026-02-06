<?php

namespace Skvare\CivicrmExtension\Context\Initializer;

use Skvare\CivicrmExtension\Context\CivicrmContext;
use Behat\Behat\Context\Context;
use Behat\Behat\Context\Initializer\ContextInitializer;

class CivicrmInitializer implements ContextInitializer {

  private array $notifications;

  public function __construct(array $notifications) {
    $this->notifications = $notifications;
  }

  public function initializeContext(Context $context) {
    if (!$context instanceof CivicrmContext) {
      return;
    }

    $context->initializeConfig($this->notifications);
  }
}
