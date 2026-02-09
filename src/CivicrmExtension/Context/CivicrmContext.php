<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Gherkin\Node\PyStringNode;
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
  public function deleteCivicrmEntity($entity, $property, $value) {
    $this->deleteEntities[$entity][] = [$property => $value];
  }

  #[Given('I execute the API for( the) :entity_type entity and :action action:')]
  public function executeApi($entity_type, $action, PyStringNode $json) {
    $json = json_decode($json->getRaw(), TRUE);

    if (empty($json)) {
      throw new \Exception('Invalid JSON format.');
    }

    $this->storedResult = civicrm_api4($entity_type, $action, $json + ['checkPermissions' => FALSE])->getArrayCopy();

    if ($action == 'create') {
      $this->deleteEntities[$entity_type][] = ['id' => $this->storedResult[0]['id']];
    }
  }

  #[Then('I should see :value in the :field quick search result')]
  public function quickSearch($field, $value) {
    $this->clickElement('form[name="search_block"]');
    $this->clickElement('input[value="' . $field . '"][name="quickSearchField"]');

    $page = $this->getSession()->getPage();
    $page->fillField('crm-qsearch-input', $value);

    $ajax_timeout = $this->getMinkParameter('ajax_timeout');
    $page->waitFor($ajax_timeout, function () use ($page) {
      return $page->find('css', 'ul.crm-quickSearch-results');
    });

    $block = $page->find('css', 'ul.crm-quickSearch-results');
    var_dump($block->getHtml());

    if ($block) {
      $results = $block->findAll('css', 'li.ui-menu-item');

      foreach ($results as $element) {
        if (strpos(trim($element->find('css', 'a')->getText()), $value) !== false) {
          return;
        }
      }
    }

    throw new ExpectationException('Result not found.', $this->getSession()->getDriver());
  }

}
