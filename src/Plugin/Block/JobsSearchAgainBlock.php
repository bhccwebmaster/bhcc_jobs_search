<?php
/**
  * @file
  * contains \Drupal\bhcc_jobs_search\Plugin\Block\JobsSearchAgainBlock
  */
namespace Drupal\bhcc_jobs_search\Plugin\Block;

use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Block\Blockbase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
  * Provides a search block for Tribepad
  * @Block (
  *   id = "jobs_search_again_block",
  *   admin_label = "Jobs search again block"
  * )
  */

class JobsSearchAgainBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Form builder service.
   *
   * @var \Drupal\Core\Form\FormBuilderInterface
   */
  protected $formBuilder;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('form_builder'),
    );
  }

  /**
   * Initialise new service page block instance.
   *
   * @param array $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Form\FormBuilderInterface $form_builder
   *   The form builder service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, FormBuilderInterface $form_builder) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->formBuilder = $form_builder;
  }

  /**
    * {@inheritdoc}
	*/
  public function build() {
    return $this->formBuilder->getForm('Drupal\bhcc_jobs_search\Form\SearchAgainForm');
  }
}
