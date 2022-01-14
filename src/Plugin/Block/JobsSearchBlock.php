<?php
/**
  * @file
  * contains \Drupal\bhcc_jobs_search\Plugin\Block\JobsSearchBlock
  */
namespace Drupal\bhcc_jobs_search\Plugin\Block;

use Drupal\Core\Block\Blockbase;

/**
  * Provides a search block for Tribepad
  * @Block (
  *   id = "jobs_search_block",
  *   admin_label = "Jobs search block"
  * )
  */

class JobsSearchBlock extends BlockBase {

  /**
    * {@inheritdoc}
	*/
  public function build() {
    return \Drupal::formBuilder()->getForm('Drupal\bhcc_jobs_search\Form\SearchForm');
  }
}