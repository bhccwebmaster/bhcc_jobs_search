<?php
/**
 * @file
 * Contains \Drupal\bhcc_jobs_search\Controller\JobDetails
 */

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;

class JobDetails extends ControllerBase {

  public function content() {

    // Retrieve job ID from query
    $job_id = $_GET['job_id'];

    //Call Tribepad search webservice with wsqueries passed as the queries token
    $wsdata = \Drupal::service('wsdata');
    $ws_job = $wsdata->call('tribepad_job_retrieve', 'get', Array('jobID' => $job_id,));

    //Declare common error handling variables
    $ws_job_error = '';
    $ws_job_returned = false;
    $ws_files_array = Array();

    // Retrieve tokens
    if ($ws_job) {
      $displaycontract = \Drupal::service('bhcc_jobs_search.display_contract');
      $module_path = drupal_get_path('module', 'bhcc_jobs_search');
		  $ws_job_returned = TRUE;
      $ws_job_job_title = html_entity_decode($ws_job['job']['job_title']);
      $ws_job_job_reference = html_entity_decode($ws_job['job']['reference']);
      $ws_job_positions = html_entity_decode($ws_job['job']['no_of_positions']);
      $ws_job_contract = $displaycontract->display_contract($ws_job['job']['job_type']);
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
		  $ws_job_logo = html_entity_decode($ws_job['job']['media']['logo']['url'] ?? NULL);

      // Generate map references
      $ws_job_lon = $ws_job['job']['location_lon'];
      $ws_job_lat = $ws_job['job']['location_lat'];
      $ws_map_ref = [
        'longitude' => $ws_job_lon,
        'latitude' => $ws_job_lat,
      ];

      // Hide apply button
      $ws_job_noapply = $ws_job['job']['no_apply'];

      if ($ws_job_noapply == 1) {
        $ws_job_hideapply = 'hide';
      }

      // Retrieve files

      $ws_job_files = ($ws_job['job']['files']);

      if($ws_job_files) {
        $ws_job_file_array = Array();

        $file_count = count($ws_job_files);

        if($ws_job['job']['files']['file']['0']) {
          $ws_job_file_array = ($ws_job['job']['files']['file']);
        }
        else {
          $ws_job_file_array = ($ws_job['job']['files']);
        }

        foreach($ws_job_file_array as $value) {
          $ws_files_array[] = Array (
            'url' => html_entity_decode($value['url']),
            'filename' => html_entity_decode($value['description']),
          );
        };
      }

      $todaymidnight = strtotime('today midnight');
      $applyby = strtotime($ws_job_closing_date);
      if ($todaymidnight > $applyby && !$ws_job['job']['evergreen']) {
        $jobexpired = 'expired';
		    $ws_job_hideapply = 'hide';
      }

      if($ws_job['job']['evergreen']) {
        $ws_job_closing_date = '';
      }
    }
	  else {
      $ws_job_job_title = 'Job not found';
      $ws_job_error = 'This job cannot be found or there is an issue with the job search.';
    }

	  $search_form = $this->formBuilder()->getForm('\Drupal\bhcc_jobs_search\Form\SearchAgainForm');

    // Return values to template
    return [
      '#theme' => 'job_details',
      '#returned' => $ws_job_returned,
      '#title' => $ws_job_job_title,
      '#reference' => $ws_job_job_reference,
      '#positions' => $ws_job_positions,
      '#contract' => $ws_job_contract,
      '#salary' =>  $ws_job_salary,
      '#hours' => $ws_job_hours,
	    '#posteddate' => $ws_job_posted_date,
      '#closingdate' => $ws_job_closing_date,
      '#category' => $ws_job_category,
      '#organisation' => $ws_job_organisation,
      '#directorate' => $ws_job_directorate,
      '#location' => $ws_job_location,
      '#package' =>	['#markup' => $ws_job_package_description,
			 '#allowed_tags' => ['iframe','a','html', 'p', 'strong', 'br', 'img', 'em', 'ul', 'li', 'ol'],
			],
      '#introduction' => ['#markup' => $ws_job_job_introduction,
			  '#allowed_tags' => ['iframe','a','html', 'p', 'strong', 'br', 'img', 'em', 'ul', 'li', 'ol'],
			],
      '#additionalinfo' => ['#markup' => $ws_job_additional_information,
			  '#allowed_tags' => ['iframe','a','html', 'p', 'strong', 'br', 'img', 'em', 'ul', 'li', 'ol'],
			],
      '#companyinfo' =>  ['#markup' => $ws_job_company_information,
			  '#allowed_tags' => ['iframe','a','html', 'p', 'strong', 'br', 'img', 'em', 'ul', 'li', 'ol'],
			],
      '#jobID' => $job_id,
      '#modulepath' => $module_path,
      '#error' => $ws_job_error,
	    '#logo' => $ws_job_logo,
	    '#mapref' => $ws_map_ref,
	    '#files' => $ws_files_array,
	    '#hideapply' => $ws_job_hideapply ?? NULL,
	    '#form' => $search_form,
      '#jobexpired' => $jobexpired ?? NULL,
    ];
  }
}
