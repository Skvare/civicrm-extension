<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Behat\Tester\Exception\PendingException;
use Behat\Mink\Exception\ExpectationException;
use Behat\MinkExtension\Context\RawMinkContext;
use Behat\Step\Given;
use Behat\Step\Then;

class CivicrmContext extends RawCivicrmContext {

  #[Then('I should see the success notification( containing) :message')]
  public function assertSuccessNotification($message) {
    $this->assert(
      $message,
      'success_notification_selector',
      "The page '%s' does not contain any success messages",
      "The page '%s' does not contain the success message '%s'",
    );
  }

  #[Given('I mark the :entity with :property :value for deletion')]
  public function deleteCivicrmEntity($entity, $property, $value): void {
    $this->deleteEntities[$entity][] = [$property => $value];
  }

}
