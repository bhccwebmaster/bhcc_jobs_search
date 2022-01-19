<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 *
 */
class OpenVacancies extends ControllerBase {

  /**
   *
   */
  public function content() {

    // Retrieve queries from URL and send to TribePad API.
    $build_query = http_build_query($_GET) . "\n";
    $wsqueries = '&include_custom_fields=1&region_id=56&view_mode[0]=1&view_mode[1]=2&' . $build_query;

    // Retrieve wsdata service.
    $wsdata = \Drupal::service('wsdata');

    // Call Tribepad search webservice with URL paramters passed as the queries token.
    $ws_search = $wsdata->call('tribepad_search_', 'get', ['queries' => $wsqueries]);

    // Create variable that will contain the number of jobs returned or error message.
    $ws_search_result = '';

    // Create array that will contain the results of the search.
    $ws_search_result_array = [];

    // Create array that will contain the pagination links.
    $pgn_links = [];

    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\SearchAgainForm');
    $alert_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\JobAlertForm');

    // If the webservice has run, return results.
    if ($ws_search) {

      // Store total jobs from summary as variable.
      $ws_search_total_jobs = $ws_search['summary']['total_jobs'];

      // Retrieve the display contact service.
      $displaycontract = \Drupal::service('bhcc_jobs_search.display_contract');

      // If jobs are returned, extract data as tokens for template.
      if ($ws_search_total_jobs) {

        // Array data structure is different for single and multiple jobs.
        if (!empty($ws_search['jobs']['job']['0'])) {
          $ws_search_jobs = $ws_search['jobs']['job'];
          // Return multiple jobs found message.
          $ws_search_result = $ws_search_total_jobs;
        }
        else {
          $ws_search_jobs = $ws_search['jobs'];
          // Return one job found message.
          $ws_search_result = $ws_search_total_jobs;
        }

        // Iterate over results regardless of number.
        foreach ($ws_search_jobs as $value) {
          $process_apply_date = '';
          if (!$value['evergreen']) {
            $process_apply_date = date_format(date_create($value['expiry_date']), "j F Y");
          }
          $ws_search_result_array[] = [
            'job_id' => html_entity_decode($value['job_id']),
            'job_title' => html_entity_decode($value['job_title']),
            'directorate' => trim(html_entity_decode($value['business_unit'])),
            'location' => html_entity_decode($value['location_city']),
            'salary' => html_entity_decode($value['salaryDisplay']),
            // Use the display contract service to convert type code into text.
            'contract' => html_entity_decode($displaycontract->display_contract($value['job_type'])),
            'apply' => $process_apply_date,
            'posted' => date_format(date_create($value['open_date']), "j F Y"),
          ];
        };
      }
      // If zero jobs are returned, display no jobs found message.
      elseif ($ws_search_total_jobs == 0) {
        $ws_search_result = 'Zero';
      }
      // If the web service doesn't return a jobs number, display an error message.
      else {
        $ws_search_result = 'Error';
      }

    }
    // If the web service returns no data, display an error message.
    else {
      $ws_search_result = 'Error';
    }

    // Pagination
    // Only run if there are jobs.
    if ($ws_search_total_jobs) {

      // Retrieve total number of jobs.
      $pgn_results = $ws_search_total_jobs;

      // Retrieve job limit per page, default to 10 if none is set.
      $getNum = \Drupal::request()->query->get('num');
      $pgn_num = !empty($getNum) ? $getNum : 10;

      // Retrieve page number, default to 1 if none is set.
      $getPgn_pageNum = \Drupal::request()->query->get('pageNum');
      $pgn_pageNum = !empty($getPgn_pageNum) ? $getPgn_pageNum : 10;

      // Calculate total number of pagination links by dividing results by job limit per page and rounding up.
      $pgn_page_total = ceil($pgn_results / $pgn_num);

      // Only run if the number of page links is greater than one.
      if ($pgn_page_total > 1) {

        // Create a first button.
        $pgn_first_get = $_GET;
        $pgn_first_get['pageNum'] = 1;
        $pgn_first_link = 'open-vacancies?' . http_build_query($pgn_first_get, '', '&');
        $pgn_links[] = [
          'value' => ['#markup' => '<span class="fas fa-angle-double-left"></span><span class="sr-only">First page</span>'],
          'href' => $pgn_first_link,
          'class' => 'skip-end',
        ];

        // Create a last button.
        if ($pgn_pageNum > 1) {
          $pgn_previous_get = $_GET;
          $pgn_previous_get['pageNum'] = ($pgn_pageNum - 1);
          $pgn_previous_link = 'open-vacancies?' . http_build_query($pgn_previous_get, '', '&');
          $pgn_links[] = [
            'value' => ['#markup' => '<span class="fas fa-angle-left"></span><span class="sr-only">Previous page</span>'],
            'href' => $pgn_previous_link,
            'class' => 'skip-one',
          ];
        }
        else {
          $pgn_previous_get = $_GET;
          $pgn_previous_link = 'open-vacancies?' . http_build_query($pgn_previous_get, '', '&');
          $pgn_links[] = [
            'value' => ['#markup' => '<span class="fas fa-angle-left"></span><span class="sr-only">Previous page</span>'],
            'href' => $pgn_previous_link,
            'class' => 'skip-one',
          ];
        }

        // Create an array of links for the page links.
        for ($i = 1; $i <= $pgn_page_total; $i++) {

          // If the page link doesn't equal the page number, link to it.
          if ($i != $pgn_pageNum) {
            $pgn_page_get = $_GET;
            $pgn_page_get['pageNum'] = ($i);
            $pgn_page_link = 'open-vacancies?' . http_build_query($pgn_page_get, '', '&');
            $pgn_links[] = [
              'value' => $i,
              'href' => $pgn_page_link,
            ];
          }
          else {
            $pgn_page_get = $_GET;
            $pgn_page_link = 'open-vacancies?' . http_build_query($pgn_page_get, '', '&');
            $pgn_links[] = [
              'value' => $i,
              'href' => $pgn_page_link,
              'class' => 'active',
            ];
          }
        }

        // Create a next button.
        if ($pgn_pageNum < $pgn_page_total) {
          $pgn_next_get = $_GET;
          $pgn_next_get['pageNum'] = ($pgn_pageNum + 1);
          $pgn_next_link = 'open-vacancies?' . http_build_query($pgn_next_get, '', '&');
          $pgn_links[] = [
            'value' => ['#markup' => '<span class="fas fa-angle-right"></span><span class="sr-only">Next page</span>'],
            'href' => $pgn_next_link,
            'class' => 'skip-one',
          ];
        }
        else {
          $pgn_next_get = $_GET;
          $pgn_next_link = 'open-vacancies?' . http_build_query($pgn_next_get, '', '&');
          $pgn_links[] = [
            'value' => ['#markup' => '<span class="fas fa-angle-right"></span><span class="sr-only">Next page</span>'],
            'href' => $pgn_next_link,
            'class' => 'skip-one',
          ];
        }

        // Create a last button.
        $pgn_first_get = $_GET;
        $pgn_first_get['pageNum'] = $pgn_page_total;
        $pgn_first_link = 'open-vacancies?' . http_build_query($pgn_first_get, '', '&');
        $pgn_links[] = [
          'value' => ['#markup' => '<span class="fas fa-angle-double-right"></span><span class="sr-only">Last page</span>'],
          'href' => $pgn_first_link,
          'class' => 'skip-end',
        ];
      }
    }

    // Return values to template.
    return [
      '#theme' => 'open_vacancies',
      '#title' => 'Our vacancies',
      '#results' => $ws_search_result_array,
      '#jobsfound' => $ws_search_result,
      '#pagination' => $pgn_links,
      '#form' => $search_form,
      '#alertform' => $alert_form,
    ];
  }

}
