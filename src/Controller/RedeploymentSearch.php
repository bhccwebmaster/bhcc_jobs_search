<?php
/**
 * @file
 * Contains \Drupal\bhcc_jobs_search\Controller\RedeploymentSearch
 */

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;

class RedeploymentSearch extends ControllerBase {

  public function content() {
    
    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\RedeploymentForm');
    return [
      '#theme' => 'search_page',
	  '#title' => 'Search for redeployment jobs',
      '#form' => $search_form
    ];

  }
}