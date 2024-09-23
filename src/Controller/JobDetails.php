<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Extension\ModuleExtensionList;
use Drupal\bhcc_jobs_search\DisplayContract;
use Drupal\wsdata\WSDataService;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Job details controller.
 */
class JobDetails extends ControllerBase implements ContainerInjectionInterface {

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
   * Module extension list service.
   *
   * @var Drupal\Core\Extension\ModuleExtensionList
   */
  protected $moduleExtensionList;

  /**
   * Constructor.
   *
   * @param \Drupal\wsdata\WSDataService $ws_data
   *   WS data service.
   * @param \Drupal\bhcc_jobs_search\DisplayContract $display_contract
   *   Display contract service.
   * @param \Drupal\Core\Extension\ModuleExtensionList $module_extension_list
   *   Module exension list service.
   */
  public function __construct(WSDataService $ws_data, DisplayContract $display_contract, ModuleExtensionList $module_extension_list) {
    $this->wsData = $ws_data;
    $this->displayContract = $display_contract;
    $this->moduleExtensionList = $module_extension_list;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata'),
      $container->get('bhcc_jobs_search.display_contract'),
      $container->get('extension.list.module'),
    );
  }

  /**
   * Job details content method.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   Syfony request service.
   *
   * @return array
   *   Build array.
   */
  public function content(Request $request) {

    // Retrieve job ID from query.
    $job_id = $request->query->get('job_id');

    // Check if the job_id is in query string if not return a 404.
    if (!$job_id) {
      throw new NotFoundHttpException();
    }

    // Call Tribepad search webservice with wsqueries
    // passed as the queries token.
    $ws_job = $this->wsData->call('tribepad_job_retrieve', 'get', ['jobID' => $job_id]);

    // Also trigger 404 if no job found.
    if (empty($ws_job)) {
      throw new NotFoundHttpException();
    }

    // Declare common error handling variables.
    $ws_job_error = '';
    $ws_job_returned = FALSE;
    $ws_files_array = [];

    // Retrieve tokens.
    if ($ws_job) {

      // Try to clean up responses that are empty arrays.
      $this->filterBlankValues($ws_job['job']);

      $module_path = $this->moduleExtensionList->getPath('bhcc_jobs_search');
      $ws_job_returned = TRUE;
      $ws_job_job_title = html_entity_decode($ws_job['job']['job_title']);
      $ws_job_job_reference = html_entity_decode($ws_job['job']['reference']);
      $ws_job_positions = html_entity_decode($ws_job['job']['no_of_positions']);
      $ws_job_contract = $this->displayContract->transformContract($ws_job['job']['job_type']);
      $ws_job_salary = html_entity_decode($ws_job['job']['salaryText']);
      $ws_job_hours = html_entity_decode($ws_job['job']['shift_hours']);
      $ws_job_closing_date = '';
      $ws_job_posted_date = date_format(date_create($ws_job['job']['open_date']), "j F Y");
      $ws_job_closing_date = date_format(date_create($ws_job['job']['expiry_date']), "j F Y");
      $ws_job_category = html_entity_decode($ws_job['job']['category_name']);
      $ws_job_organisation = html_entity_decode($ws_job['job']['region']);
      $ws_job_directorate = trim(html_entity_decode($ws_job['job']['business_unit']));
      $ws_job_location = html_entity_decode($ws_job['job']['location_city']);
      $ws_job_package_description = html_entity_decode($ws_job['job']['package_description']);
      $ws_job_job_introduction = html_entity_decode($ws_job['job']['summary_external']);
      $ws_job_additional_information = html_entity_decode($ws_job['job']['ideal_candidate']);
      $ws_job_company_information = html_entity_decode($ws_job['job']['about_company']);
      $ws_job_logo = html_entity_decode($ws_job['job']['media']['logo']['url'] ?? '');
      $ws_show_map = html_entity_decode($ws_job['job']['show_map'] ?? '');

      if ($ws_show_map == '1') {
        // Generate map references.
        $ws_job_lon = $ws_job['job']['location_lon'];
        $ws_job_lat = $ws_job['job']['location_lat'];
        $ws_map_ref = [
          'longitude' => $ws_job_lon,
          'latitude' => $ws_job_lat,
        ];
      }

      // Hide apply button.
      $ws_job_noapply = $ws_job['job']['no_apply'];

      if ($ws_job_noapply == 1) {
        $ws_job_hideapply = 'hide';
      }

      // Retrieve files.
      $ws_job_files = ($ws_job['job']['files']) ?? NULL;

      if ($ws_job_files) {
        $ws_job_file_array = [];

        if (!empty($ws_job['job']['files']['file']['0'])) {
          $ws_job_file_array = ($ws_job['job']['files']['file']);
        }
        else {
          $ws_job_file_array = ($ws_job['job']['files']);
        }

        foreach ($ws_job_file_array as $value) {
          $this->filterBlankValues($value);
          $ws_files_array[] = [
            'url' => html_entity_decode($value['url']),
            'filename' => html_entity_decode(!empty($value['description']) ? $value['description'] : $value['url']),
          ];
        };
      }

      $todaymidnight = strtotime('today midnight');
      $applyby = strtotime($ws_job_closing_date);
      if ($todaymidnight > $applyby && !$ws_job['job']['evergreen']) {
        $jobexpired = 'expired';
        $ws_job_hideapply = 'hide';
      }

      if ($ws_job['job']['evergreen']) {
        $ws_job_closing_date = '';
      }
    }
    else {
      $ws_job_job_title = 'Job not found';
      $ws_job_error = 'This job cannot be found or there is an issue with the job search.';
    }

    $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\SearchAgainForm');

    // Preset allowed html tags array.
    $allowed_tags = [
      'iframe',
      'a',
      'html',
      'p',
      'strong',
      'br',
      'img',
      'em',
      'ul',
      'li',
      'ol',
    ];
    // Return values to template.
    return [
      '#theme' => 'job_details',
      '#returned' => $ws_job_returned,
      '#title' => $ws_job_job_title,
      '#reference' => $ws_job_job_reference ?? NULL,
      '#positions' => $ws_job_positions ?? NULL,
      '#contract' => $ws_job_contract ?? NULL,
      '#salary' => $ws_job_salary ?? NULL,
      '#hours' => $ws_job_hours ?? NULL,
      '#posteddate' => $ws_job_posted_date ?? NULL,
      '#closingdate' => $ws_job_closing_date ?? NULL,
      '#category' => $ws_job_category ?? NULL,
      '#organisation' => $ws_job_organisation ?? NULL,
      '#directorate' => $ws_job_directorate ?? NULL,
      '#show_map' => $ws_show_map ?? NULL,
      '#location' => $ws_job_location ?? NULL,
      '#package' => [
        '#markup' => $ws_job_package_description ?? NULL,
        '#allowed_tags' => $allowed_tags,
      ],
      '#introduction' => [
        '#markup' => $ws_job_job_introduction ?? NULL,
        '#allowed_tags' => $allowed_tags,
      ],
      '#additionalinfo' => [
        '#markup' => $ws_job_additional_information ?? NULL,
        '#allowed_tags' => $allowed_tags,
      ],
      '#companyinfo' => [
        '#markup' => $ws_job_company_information ?? NULL,
        '#allowed_tags' => $allowed_tags,
      ],
      '#jobID' => $job_id,
      '#modulepath' => $module_path ?? NULL,
      '#error' => $ws_job_error,
      '#logo' => $ws_job_logo ?? NULL,
      '#mapref' => $ws_map_ref ?? NULL,
      '#files' => $ws_files_array,
      '#hideapply' => $ws_job_hideapply ?? NULL,
      '#form' => $search_form,
      '#jobexpired' => $jobexpired ?? NULL,
    ];
  }

  /**
   * Filter blank values.
   *
   * Try to clean up responses that are empty arrays,
   * which Tribepad sends when a field is empty.
   *
   * @param array $arr
   *   (By reference) Array o filter.
   */
  protected function filterBlankValues(array &$arr) :void {
    foreach ($arr as $key => $value) {
      if ($value == [] || (empty($value) && $value !== 0)) {
        $arr[$key] = '';
      }
    }
  }

}
