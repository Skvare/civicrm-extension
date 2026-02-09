<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Behat\Tester\Exception\PendingException;
use Behat\Hook\AfterScenario;
use Behat\Mink\Exception\ExpectationException;
use Behat\MinkExtension\Context\RawMinkContext;
use Behat\Step\Given;
use Behat\Step\Then;
use Civi\Api4\Group;

/**
 * Class for RawCivicrmContext.
 */
class RawCivicrmContext extends RawMinkContext {

  protected array $storedResult = [];
  protected array $contacts = [];
  protected array $deleteEntities = [];

  private array $notifications;

  /**
   * Initializes context.
   */
  public function __construct() {
    // TODO: Rely on Drupal for now.
    \Drupal::service('civicrm')->initialize();
  }

  /**
   * Initializes configuration.
   */
  public function initializeConfig(array $notifications) {
    $this->notifications = $notifications;
  }

  /**
   * Delete entities created manually that are marked for deletion.
   */
  #[AfterScenario]
  public function deleteEntites() {
    foreach ($this->deleteEntities as $entity_type => $entities) {
      foreach ($entities as $conditions) {
        foreach ($conditions as $property => $value) {
          civicrm_api4($entity_type, 'delete', [
            'where' => [
              [$property, '=', $value],
            ],
            'checkPermissions' => FALSE,
          ]);
        }
      }
    }
  }

  /**
   * Wait for element to exist.
   */
  protected function assertElementExists($element) {
    $page = $this->getSession()->getPage();
    return $page->waitFor($this->getMinkParameter('ajax_timeout'), function () use ($page, $element) {
      return $page->find('css', $element);
    });
  }

  /**
   * Assert a notification is shown.
   */
  protected function assert($message, $selector, $exception_message_none, $exception_message_missing) {
    $selector = $this->getNotificationsSelector($selector);
    $return = $this->assertElementExists($selector);

    if (empty($return)) {
      throw new ExpectationException('The notification center is not found.', $this->getSession()->getDriver());
    }

    $elements = $this->getSession()->getPage()->findAll('css', $selector);

    if (empty($elements)) {
      throw new ExpectationException(sprintf($exception_message_none, $this->getSession()->getCurrentUrl()), $this->getSession()->getDriver());
    }
    foreach ($elements as $element) {
      if (strpos(trim($element->find('css', '.notify-content')->getText()), $message) !== false) {
        return;
      }
    }
    throw new ExpectationException(sprintf($exception_message_missing, $this->getSession()->getCurrentUrl(), $message), $this->getSession()->getDriver());
  }

  /**
   * Returns the CSS selector for notifications.
   */
  protected function getNotificationsSelector($name) {
    if (!isset($this->notifications[$name])) {
      throw new \Exception(sprintf('No such selector configured: %s', $name));
    }
    return $this->notifications[$name];
  }

  /**
   * Click on an element.
   */
  protected function clickElement($element) {
    $page = $this->getSession()->getPage();
    $element = $page->find('css', $element);

    if (empty($element)) {
      throw new Exception("No html element found for the selector ('$selector')");
    }

    $element->click();
  }

}
