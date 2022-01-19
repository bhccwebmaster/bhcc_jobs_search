<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 *
 */
class RedeploymentSearch extends ControllerBase {

  /**
   *
   */
  public function content() {

    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\RedeploymentForm');
    return [
      '#theme' => 'search_page',
      '#title' => 'Search for redeployment jobs',
      '#form' => $search_form,
    ];

  }

}
