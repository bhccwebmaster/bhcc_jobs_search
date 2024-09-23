<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\bhcc_jobs_search\DisplayContract;
use Drupal\wsdata\WSDataService;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Schools vacancy bulletin controller.
 */
class SchoolsVacancyBulletin extends ControllerBase implements ContainerInjectionInterface {

  /**
   * WS Data service.
   *
   * @var Drupal\wsdata\WSDataService
   */
  protected $wsData;

  /**
   * Display contract service.
   *
   * @var Drupal\bhcc_jobs_search\DisplayContract
   */
  protected $displayContract;

  /**
   * Constructor.
   *
   * @param \Drupal\wsdata\WSDataService $ws_data
   *   WS data service.
   * @param \Drupal\bhcc_jobs_search\DisplayContract $display_contract
   *   Display contract service.
   */
  public function __construct(WSDataService $ws_data, DisplayContract $display_contract) {
    $this->wsData = $ws_data;
    $this->displayContract = $display_contract;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata'),
      $container->get('bhcc_jobs_search.display_contract'),
    );
  }

  /**
   * School bu;;etin content method.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   Syfony request service.
   *
   * @return array
   *   Build array.
   */
  public function content(Request $request) {

    // Get query string.
    $query_vars = $request->query->all();

    // Retrieve queries from URL and send to TribePad API.
    $build_query = http_build_query($query_vars) . "\n";
    $wsqueries = '&num=999&business_unit_id=197&include_custom_fields=1&region_id=56&view_mode[0]=1&view_mode[1]=2&' . $build_query;

    // Call Tribepad search webservice with URL paramters
    // passed as the queries token.
    $ws_search = $this->wsData->call('tribepad_search_', 'get', ['queries' => $wsqueries]);

    // Create variable that will contain the number of jobs returned
    // or error message.
    $ws_search_result = '';

    // Create array that will contain the results of the search.
    $ws_search_result_array = [];

    // If the webservice has run, return results.
    if ($ws_search) {

      // Store total jobs from summary as variable.
      $ws_search_total_jobs = $ws_search['summary']['total_jobs'];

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
          $pattern = $value['custom_fields']['custom_field']['1']['custom_field_answer'];
          if (!is_string($pattern)) {
            $pattern = '';
          }
          $ws_search_result_array[] = [
            'job_id' => html_entity_decode($value['job_id']),
            'job_title' => html_entity_decode($value['job_title']),
            'directorate' => trim(html_entity_decode($value['business_unit'])),
            'location' => html_entity_decode($value['location_city']),
            // Use the display contract service to convert type code into text.
            'contract' => html_entity_decode($this->displayContract->transformContract($value['job_type'])),
            'apply' => $process_apply_date,
            'reference' => html_entity_decode($value['reference']),
            'pattern' => html_entity_decode($pattern),
            'salary' => html_entity_decode($value['custom_fields']['custom_field']['9']['custom_field_answer']),
            'expiry' => $value['expiry_date'],
          ];
        };
        array_multisort(array_column($ws_search_result_array, 'expiry'), SORT_ASC, $ws_search_result_array);

      }
      // If zero jobs are returned, display no jobs found message.
      elseif ($ws_search_total_jobs == 0) {
        $ws_search_result = 'Zero';
      }
      // If the web service doesn't return a jobs number,
      // display an error message.
      else {
        $ws_search_result = 'Error';
      }

    }
    // If the web service returns no data, display an error message.
    else {
      $ws_search_result = 'Error';
    }

    // Return values to template.
    return [
      '#theme' => 'schools_vacancies',
      '#title' => 'Schools vacancies',
      '#results' => $ws_search_result_array,
      '#jobsfound' => $ws_search_result,
    ];
  }

}
