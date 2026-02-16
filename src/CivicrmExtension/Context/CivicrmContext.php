<?php

namespace Skvare\CivicrmExtension\Context;

use Behat\Behat\Tester\Exception\PendingException;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Mink\Exception\ExpectationException;
use Behat\MinkExtension\Context\RawMinkContext;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Civi\Api4\Contact;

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
    throw new PendingException();
  }

  #[Given('I am on contact with :property :value record')]
  public function contactRecordPage($property, $value) {
    $contact = Contact::get(FALSE)
      ->addSelect('id')
      ->addWhere($property, '=', $value)
      ->setLimit(1)
      ->execute()
      ->single();

    $this->getSession()->visit($this->locatePath("/civicrm/contact/view?reset=1&cid=" . $contact['id']));
  }

  #[When('I fill in select2 input :field with :value and select :select')]
  public function iFillInSelectInputWithAndSelect($field, $value, $select) {
    $page = $this->getSession()->getPage();

    $input_field = $page->find('css', $field);
    if (!$input_field) {
      throw new \Exception('No field found');
    }

    $choice = $input_field->getParent()->find('css', '.select2-choices');
    if (!$choice) {
      throw new \Exception('No select2 choice found');
    }

    $choice->press();

    $select2_input = $page->find('css', '.select2-input');
    if (!$select2_input) {
      throw new \Exception('No input found');
    }
    $select2_input->setValue($value);

    $this->getSession()->wait(1000);

    $chosen_results = $page->findAll('css', '.select2-results li');
    foreach ($chosen_results as $result) {
      if ($result->getText() == $select) {
        $result->click();
        break;
      }
    }
  }
  
  #[Given('I click the :element element')]
  public function iClickTheElement(string $selector): void {
    $this->clickElement($selector);
  }

}
