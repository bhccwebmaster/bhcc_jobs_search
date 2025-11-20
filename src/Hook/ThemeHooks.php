<?php

namespace Drupal\bhcc_jobs_search\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for bhcc_jobs_search.
 */
class ThemeHooks {

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme($existing, $type, $theme, $path) {
    return [
      'search_page' => [
        'variables' => [
          'title' => NULL,
          'form' => NULL,
        ],
      ],
      'schools_vacancies' => [
        'variables' => [
          'title' => NULL,
          'results' => NULL,
          'jobsfound' => NULL,
        ],
      ],
      'open_vacancies' => [
        'variables' => [
          'title' => NULL,
          'results' => NULL,
          'jobsfound' => NULL,
          'pagination' => NULL,
          'form' => NULL,
          'alertform' => NULL,
          'pager' => NULL,
        ],
      ],
      'job_details' => [
        'variables' => [
          'returned' => NULL,
          'title' => NULL,
          'reference' => NULL,
          'positions' => NULL,
          'contract' => NULL,
          'salary' => NULL,
          'hours' => NULL,
          'posteddate' => NULL,
          'closingdate' => NULL,
          'category' => NULL,
          'organisation' => NULL,
          'directorate' => NULL,
          'show_map' => NULL,
          'location' => NULL,
          'package' => NULL,
          'introduction' => NULL,
          'additionalinfo' => NULL,
          'companyinfo' => NULL,
          'jobID' => NULL,
          'modulepath' => NULL,
          'error' => NULL,
          'mapref' => NULL,
          'files' => NULL,
          'logo' => NULL,
          'hideapply' => NULL,
          'form' => NULL,
          'jobexpired' => NULL,
        ],
      ],
    ];
  }

  /**
   * Implements hook_preprocess_search_page().
   */
  #[Hook('preprocess_search_page')]
  public function preprocessSearchPage(&$variables) {
    $variables['#attached']['library'][] = 'bhcc_jobs_search/jobs_search_style';
  }

  /**
   * Implements hook_preprocess_open_vacancies().
   */
  #[Hook('preprocess_open_vacancies')]
  public function preprocessOpenVacancies(&$variables) {
    $variables['#attached']['library'][] = 'bhcc_jobs_search/jobs_search_style';
  }

  /**
   * Implements hook_preprocess_job_details().
   */
  #[Hook('preprocess_job_details')]
  public function preprocessJobDetails(&$variables) {
    $variables['#attached']['library'][] = 'bhcc_jobs_search/jobs_search_style';
    $variables['#attached']['drupalSettings']['maps']['items'] = $variables['mapref'];
  }

}
