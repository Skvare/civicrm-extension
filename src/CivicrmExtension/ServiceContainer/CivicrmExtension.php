<?php

namespace Skvare\CivicrmExtension\ServiceContainer;

use Behat\Behat\Context\ServiceContainer\ContextExtension;
use Behat\Testwork\ServiceContainer\Extension;
use Behat\Testwork\ServiceContainer\ExtensionManager;
use Skvare\CivicrmExtension\Context\Initializer\CivicrmInitializer;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use HelloWorld\Context\Initializer\HelloWorldInitializer;

class CivicrmExtension implements Extension {

  /**
   * {@inheritdoc}
   */
  public function getConfigKey() {
    return 'skvare_civicrm_extension';
  }

  /**
   * {@inheritdoc}
   */
  public function initialize(ExtensionManager $extensionManager) {
    return;
  }

  /**
   * {@inheritdoc}
   */
  public function configure(ArrayNodeDefinition $builder) {
    $builder->
    children()->
    arrayNode('notifications')->
      addDefaultsIfNotSet()->
      children()->
        scalarNode('success_notification_selector')->end()->
        scalarNode('warning_notification_selector')->end()->
        scalarNode('info_notification_selector')->end()->
        scalarNode('error_notification_selector')->end()->
      end()->
    end();
  }

  /**
   * {@inheritdoc}
   */
  public function load(ContainerBuilder $container, array $config) {
    $definition = new Definition(CivicrmInitializer::class, [
      $config['notifications'],
    ]);

    $definition->addTag(ContextExtension::INITIALIZER_TAG);
    $container->setDefinition('skvare_civicrm_extension.context_initializer', $definition);
  }

  /**
   * {@inheritdoc}
   */
  public function process(ContainerBuilder $container) {
    return;
  }

}
