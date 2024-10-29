<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Pager\PagerManagerInterface;
use Drupal\bhcc_jobs_search\DisplayContract;
use Drupal\wsdata\WSDataService;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;

/**
 * Open Vacancies Controller.
 */
class OpenVacancies extends ControllerBase implements ContainerInjectionInterface {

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
   * Pager Manager.
   *
   * @var Drupal\Core\Pager\PagerManagerInterface
   */
  protected $pagerManager;

  /**
   * Constructor.
   *
   * @param \Drupal\wsdata\WSDataService $ws_data
   *   WS data service.
   * @param \Drupal\bhcc_jobs_search\DisplayContract $display_contract
   *   Display contract service.
   * @param \Drupal\Core\Pager\PagerManagerInterface $pager_manager
   *   Pager manager service.
   */
  public function __construct(WSDataService $ws_data, DisplayContract $display_contract, PagerManagerInterface $pager_manager) {
    $this->wsData = $ws_data;
    $this->displayContract = $display_contract;
    $this->pagerManager = $pager_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata'),
      $container->get('bhcc_jobs_search.display_contract'),
      $container->get('pager.manager')
    );
  }

  /**
   * Open Vaccanies content method.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   Syfony request service.
   *
   * @return array
   *   Build array.
   */
  public function content(Request $request) {

    // The number of jobs returned.
    $ws_search_total_jobs = '';

    // Get query string.
    $query_vars = $request->query->all();

    // Add 1 to Drupal page number for Triepad (Drupal indexes from 0).
    if (!empty($query_vars['page'])) {
      $query_vars['pageNum'] = (int) $query_vars['page'] + 1;
      unset($query_vars['page']);
    }

    // Retrieve queries from URL and send to TribePad API.
    $build_query = http_build_query($query_vars) . "\n";
    unset($query_vars['pageNum']);
    $wsqueries = '&include_custom_fields=1&region_id=56&view_mode[0]=1&view_mode[1]=2&' . $build_query;

    // Call Tribepad search webservice with URL paramters
    // passed as the queries token.
    $ws_search = $this->wsData->call('tribepad_search_', 'get', ['queries' => $wsqueries]);

    // Create variable that will contain the number of jobs returned
    // or error message.
    $ws_search_result = '';

    // Create array that will contain the results of the search.
    $ws_search_result_array = [];

    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\SearchAgainForm');
    $alert_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\JobAlertForm');

    // If the webservice has run, return results.
    if ($ws_search) {

      // Store total jobs from summary as variable.
      $ws_search_total_jobs = $ws_search['summary']['total_jobs'] ?? NULL;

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

          // Make sure each value that comes back is a string.
          // Sometimes if there is no data, Tribepad sends back an empty array.
          // @see https://github.com/bhccwebmaster/bhcclocalgov/issues/2018
          $normalise_keys = [
            'job_id',
            'job_title',
            'business_unit',
            'location_city',
            'salaryDisplay',
            'job_type',
            'open_date',
          ];
          foreach ($value as $key => &$normalised_value) {
            if (in_array($key, $normalise_keys) && is_array($normalised_value)) {
              $normalised_value = reset($normalised_value);
            }
          }
          $ws_search_result_array[] = [
            'job_id' => html_entity_decode($value['job_id'] ?? ''),
            'job_title' => html_entity_decode($value['job_title'] ?? ''),
            'directorate' => trim(html_entity_decode($value['business_unit'] ?? '')),
            'location' => html_entity_decode($value['location_city'] ?? ''),
            'salary' => html_entity_decode($value['salaryDisplay'] ?? ''),
            // Use the display contract service to convert type code into text.
            'contract' => html_entity_decode($this->displayContract->transformContract($value['job_type'] ?? '')),
            'apply' => $process_apply_date,
            'posted' => date_format(date_create($value['open_date']), "j F Y"),
          ];
        };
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

    // Pagination
    // Only run if there are jobs.
    if ($ws_search_total_jobs) {

      // Build the pagination.
      $this->pagerManager->createPager($ws_search_total_jobs, 10);
      $pager = [
        '#type' => 'pager',
        '#quantity' => 8,
        '#pagination_heading_level' => 'h3',
      ];
    }

    // Return values to template.
    return [
      '#theme' => 'open_vacancies',
      '#title' => 'Our vacancies',
      '#results' => $ws_search_result_array,
      '#jobsfound' => $ws_search_result,
      '#form' => $search_form,
      '#alertform' => $alert_form,
      '#pager' => $pager ?? NULL,
    ];
  }

}
