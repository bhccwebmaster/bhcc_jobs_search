<?php

namespace Drupal\bhcc_jobs_search\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\wsdata\WSDataService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Allows users to search for jobs through the Tribepad API.
 */
class SearchAgainForm extends FormBase implements ContainerInjectionInterface {

  /**
   * WS Data service.
   *
   * @var Drupal\wsdata\WSDataService
   */
  protected $wsData;

  /**
   * Constructor.
   *
   * @param \Drupal\wsdata\WSDataService $ws_data
   *   WS data service.
   */
  public function __construct(WSDataService $ws_data) {
    $this->wsData = $ws_data;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'bhcc_jobs_search_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {

    // Get query string.
    $query_vars = $this->getRequest()->query->all();

    // Call tribepad_option_values webservice.
    $ws_options = $this->wsData->call('tribepad_option_values', 'get');

    // If the webservice has run, build form.
    if ($ws_options) {

      $form['search_header'] = [
        '#type' => 'html_tag',
        '#tag' => 'h2',
        '#value' => $this->t('Search jobs'),
      ];

      // category=1&custom_fields%5B0%5D%5Bid%5D=13&custom_fields%5B0%5D%5Bvalue%5D=15&custom_fields%5B1%5D%5.
      // Keyword as free text input.
      $form['keyword'] = [
        '#title' => $this->t('Keyword / job reference'),
        '#type' => 'textfield',
        '#size' => 25,
        '#default_value' => $query_vars['keywords'] ?? NULL,
      ];

      // Extract Job Categories from wscall.
      $ws_job_category = $ws_options['job_categories']['job_category'];

      // Iterate over TribePad data structure so array is broken into
      // key value pairs.
      $job_category_array = [];
      foreach ($ws_job_category as $value) {
        // if($value['has_jobs']){.
        $job_category_array[$value['id']] = html_entity_decode($value['name']);
        // }
      }

      // Store job_category_array as a set of values.
      $form['job_category_options'] = [
        '#type' => 'value',
        '#value' => $job_category_array,
      ];

      // Render select using job category options values.
      $form['job_category'] = [
        '#title' => $this->t('Job category'),
        '#type' => 'select',
        '#options' => $form['job_category_options']['#value'],
        '#empty_option' => $this->t('Please select'),
        '#empty_value' => '',
        '#default_value' => $query_vars['category'] ?? NULL,
      ];

      // Extract Working Hours from wscall.
      $ws_working_hours = $ws_options['custom_fields'][1]['options'];

      // Iterate over TribePad data structure so array is broken into
      // key value pairs.
      $working_hours_array = [];
      foreach ($ws_working_hours as $value) {
        // if($value['has_jobs']){.
        $working_hours_array[$value['id']] = html_entity_decode($value['label']);
        // }
      }

      // Store working_hours_array as a set of values.
      $form['working_hours_options'] = [
        '#type' => 'value',
        '#value' => $working_hours_array,
      ];

      // Render working hours options values.
      $form['working_hours'] = [
        '#title' => $this->t('Working pattern'),
        '#type' => 'select',
        '#options' => $form['working_hours_options']['#value'],
        '#empty_option' => $this->t('Please select'),
        '#empty_value' => '',
        '#default_value' => $query_vars['custom_fields'][0]['value'] ?? NULL,
      ];

      // Extract Salary Range from wscall.
      $ws_salary_range = $ws_options['custom_fields'][7]['options'];

      // Iterate over TribePad data structure so array is broken into
      // key value pairs.
      $salary_range_array = [];
      foreach ($ws_salary_range as $value) {
        // if($value['has_jobs']){.
        $salary_range_array[$value['id']] = html_entity_decode($value['label']);
        // }
      }

      // Store salary_range_array as a set of values.
      $form['salary_range_options'] = [
        '#type' => 'value',
        '#value' => $salary_range_array,
      ];

      // Render salary options values.
      $form['salary_range'] = [
        '#title' => $this->t('Salary'),
        '#type' => 'select',
        '#options' => $form['salary_range_options']['#value'],
        '#empty_option' => $this->t('Please select'),
        '#empty_value' => '',
        '#default_value' => $query_vars['custom_fields'][1]['value'] ?? NULL,
      ];

      // Extract Job Types from wscall.
      $ws_contract_type = $ws_options['job_types']['job_type'];

      // Iterate over TribePad data structure so array is broken into
      // key value pairs.
      $contract_type_array = [];
      foreach ($ws_contract_type as $value) {
        $contract_type_array[$value['id']] = html_entity_decode($value['name']);
      }

      // Store contract_type_array array as a set of values.
      $form['contract_type_options'] = [
        '#type' => 'value',
        '#value' => $contract_type_array,
      ];

      // Render select using job category options values.
      $form['contract_type'] = [
        '#title' => $this->t('Contract type'),
        '#type' => 'select',
        '#options' => $form['contract_type_options']['#value'],
        '#empty_option' => $this->t('Please select'),
        '#empty_value' => '',
        '#default_value' => $query_vars['job_type'] ?? NULL,
      ];

      $form['actions'] = [
        '#type' => 'actions',
      ]; 

      $form['actions']['submit'] = [
        '#type' => 'submit',
        '#value' => 'Search',
        '#attributes' => ['class' => ['btn-search']],
      ];

    }

    // Webservice failure message.
    else {
      $form['submit'] = [
        '#type' => 'items',
        '#markup' => 'There is an issue with the jobs search, please try again later.',
      ];
    }

    // Vary cache by url query arguments.
    // Required so anon users get updates to the search block.
    $form['#cache']['contexts'][] = 'url.query_args';

    return $form;

  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {

    // Query key names (e.g. keywords) must match the parameter names in the API
    // Create blank array that will be appended to the search URL as queries.
    $url_queries = [];

    // If Job Category has been selected, trim, escape and append to URL.
    if ($form_state->getValue('job_category')) {
      $url_queries['category'] = trim(HTML::escape($form_state->getValue('job_category')));
    }

    // If working hours have been selected append to URL.
    if ($form_state->getValue('working_hours')) {
      $url_queries['custom_fields[0][id]'] = '13';
      $url_queries['custom_fields[0][value]'] = trim(HTML::escape($form_state->getValue('working_hours')));
    }

    // If salary range has been selected append to URL.
    if ($form_state->getValue('salary_range')) {
      $url_queries['custom_fields[1][id]'] = '24';
      $url_queries['custom_fields[1][value]'] = trim(HTML::escape($form_state->getValue('salary_range')));
    }

    // If contract type has been selected append to URL.
    if ($form_state->getValue('contract_type')) {
      $url_queries['job_type'] = trim(HTML::escape($form_state->getValue('contract_type')));
    }

    // If Keyword has been entered, trim, escape,
    // convert spaces to + and append to URL.
    if ($form_state->getValue('keyword')) {
      $url_query_keyword = trim(HTML::escape($form_state->getValue('keyword')));
      $url_queries['keywords'] = str_replace(' ', '+', $url_query_keyword);
    }

    // On submit, redirect to Open Vacancies page with appended queries.
    $form_state->setRedirect('bhcc_jobs_search.openvacancies', $url_queries);
  }

}
