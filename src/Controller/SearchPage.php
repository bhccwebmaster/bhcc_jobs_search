<?php
/**
 * @file
 * Contains \Drupal\bhcc_jobs_search\Controller\SearchPage
 */

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;

class SearchPage extends ControllerBase {

  public function content() {
    
    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\SearchForm');
    return [
      '#theme' => 'search_page',
	  '#title' => 'Search for jobs',
      '#form' => $search_form
    ];

  }
}