<?php

namespace Drupal\bhcc_jobs_search\Form;

use Drupal\bhcc_jobs_search\DisplayContract;
use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Component\Utility\Html;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\wsdata\WSDataService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Allows users to sign up for job alerts.
 */
class JobAlertForm extends FormBase implements ContainerInjectionInterface {

  /**
   * Holds arrays of query parameters.
   *
   * @var array
   */
  private $queryVars = [];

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
   * Email validator service.
   *
   * @var Drupal\Component\Utility\EmailValidatorInterface
   */
  protected $emailValidator;

  /**
   * Messenger Service.
   *
   * @var Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructor.
   *
   * @param \Drupal\wsdata\WSDataService $ws_data
   *   WS data service.
   * @param \Drupal\bhcc_jobs_search\DisplayContract $display_contract
   *   Display contract service.
   * @param Drupal\Component\Utility\EmailValidatorInterface $email_validator
   *   Email validator service.
   * @param \Drupal\Core\Messenger\MessengerInterface $messenger
   *   Messenger service.
   */
  public function __construct(WSDataService $ws_data, DisplayContract $display_contract, EmailValidatorInterface $email_validator, MessengerInterface $messenger) {
    $this->wsData = $ws_data;
    $this->displayContract = $display_contract;
    $this->emailValidator = $email_validator;
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata'),
      $container->get('bhcc_jobs_search.display_contract'),
      $container->get('email.validator'),
      $container->get('messenger')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'bhcc_jobs_search_job_alert_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {

    $form['alert_header'] = [
      '#type' => 'html_tag',
      '#tag' => 'h2',
      '#value' => $this->t('Job alerts'),
    ];

    $getcategory = '';
    $getpattern = '';
    $getcontract = '';
    $getkeywords = '';
    $getsalary = '';

    // Get query string.
    $this->queryVars = $this->getRequest()->query->all();

    if (isset($this->queryVars['category'])) {
      $getcategory = trim(HTML::escape($this->queryVars['category']));
    }

    if (isset($this->queryVars['job_type'])) {
      $getcontract = trim(HTML::escape($this->queryVars['job_type']));
    }

    if (isset($this->queryVars['keywords'])) {
      $getkeywords = trim(HTML::escape($this->queryVars['keywords']));
    }

    if (isset($this->queryVars['custom_fields']['0']['value'])) {
      $getpattern = trim(HTML::escape($this->queryVars['custom_fields']['0']['value']));
    }

    if (isset($this->queryVars['custom_fields']['1']['value'])) {
      $getsalary = trim(HTML::escape($this->queryVars['custom_fields']['1']['value']));
    }

    $textcategory = '';
    $textpattern = '';
    $textcontract = '';
    $textkeywords = '';
    $textsalary = '';

    if ($getkeywords) {
      $textkeywords = str_replace("+", " ", $getkeywords);
    }
    else {
      $textkeywords = 'All';
    }

    if ($getcategory) {
      $textcategory = $this->displayContract->transformCategory($getcategory);
    }
    else {
      $textcategory = 'All';
    }

    if ($getpattern) {
      $textpattern = $this->displayContract->transformPattern($getpattern);
    }
    else {
      $textpattern = 'All';
    }

    if ($getsalary) {
      $textsalary = $this->displayContract->transformSalary($getsalary);
    }
    else {
      $textsalary = 'All';
    }

    if ($getcontract) {
      $textcontract = $this->displayContract->transformContract($getcontract);
    }
    else {
      $textcontract = 'All';
    }

    $textintro = '<p>Set up a job alert with the following criteria - Keywords: <strong>' . $textkeywords . '</strong>, Category: <strong>' . $textcategory . '</strong>, Working Pattern: <strong>' . $textpattern . '</strong>, Salary: <strong>' . $textsalary . '</strong>, Contract Type: <strong>' . $textcontract . '</strong></p>';

    $form['intro_text'] = [
      '#type' => 'markup',
      '#markup' => $textintro,
    ];

    // Job number as free text input.
    $form['email'] = [
      '#title' => $this->t('Email address'),
      '#type' => 'textfield',
      '#size' => 50,
    ];

    // Store contract_type_array array as a set of values.
    $form['frequency_options'] = [
      '#type' => 'value',
      '#value' => [
        'D' => 'Daily',
        'W' => 'Weekly - every Monday',
      ],
    ];

    // Render select using job category options values.
    $form['frequency'] = [
      '#title' => $this->t('Frequency'),
      '#type' => 'radios',
      '#options' => $form['frequency_options']['#value'],
    ];

    $consenttext = '<p><a href="https://www.brighton-hove.gov.uk/content/jobs/council-jobs/privacy-notices" target="_blank">Privacy notice for job applicants</a></p>';

    $form['consent_text'] = [
      '#type' => 'markup',
      '#markup' => $consenttext,
    ];

    // Consent checkbox.
    $form['consent'] = [
      '#title' => $this->t('I consent to my data being used to send me job alerts'),
      '#type' => 'checkbox',
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => 'Sign up',
    // '#attributes' => ['class' => ['btn-search']],
    ];

    return $form;

  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $email_val = $form_state->getValue('email');
    if ($email_val == NULL) {
      $form_state->setErrorByName('email', $this->t('Please enter an email address'));
      return;
    }

    // Check email is valid using email validator service.
    $drupal_email_valid = $this->emailValidator->isValid($email_val);

    // Check email is valid using regex.
    // @todo add a new validator service and use that.
    $regex_email_valid = preg_match("/\w+(['.-]?\w+)*@\w+(['.-]?\w+)*(.\w{2,16})+/", $email_val);

    // Set error if either service indicates email is invalid.
    if (!$drupal_email_valid || !$regex_email_valid) {
      $form_state->setErrorByName('email', $this->t('The email address %mail is not valid', ['%mail' => $email_val]));
      return;
    }

    $frequency_val = $form_state->getValue('frequency');
    if ($frequency_val == NULL) {
      $form_state->setErrorByName('frequency', $this->t('Please select a frequency'));
      return;
    }
    $consent_val = $form_state->getValue('consent');
    if ($consent_val == NULL) {
      $form_state->setErrorByName('consent', $this->t('Please confirm your consent'));
      return;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {

    // Get query string.
    $this->queryVars = $this->getRequest()->query->all();
    
    $insertemail = trim(HTML::escape($form_state->getValue('email')));
    $insertfrequency = $form_state->getValue('frequency');

    $insertcategory = '';
    $insertpattern = '';
    $insertcontract = '';
    $insertkeywords = '';
    $insertpattern = '';
    $insertsalary = '';

    if (isset($this->queryVars['category'])) {
      $insertcategory = trim(HTML::escape($this->queryVars['category']));
    }

    if (isset($this->queryVars['job_type'])) {
      $insertcontract = trim(HTML::escape($this->queryVars['job_type']));
    }

    if (isset($this->queryVars['keywords'])) {
      $insertkeywords = trim(HTML::escape($this->queryVars['keywords']));
    }

    if (isset($this->queryVars['custom_fields']['0']['value'])) {
      $insertpattern = trim(HTML::escape($this->queryVars['custom_fields']['0']['value']));
    }

    if (isset($this->queryVars['custom_fields']['1']['value'])) {
      $insertsalary = trim(HTML::escape($this->queryVars['custom_fields']['1']['value']));
    }

    $insertdata = [
      "Email_Address" => $insertemail,
      "Frequency" => $insertfrequency,
      "Job_Category" => $insertcategory,
      "Working_Pattern" => $insertpattern,
      "Salary" => $insertsalary,
      "Contract_Type" => $insertcontract,
      "Keyword" => $insertkeywords,
    ];

    // Call Tribepad search webservice with URL paramters passed as
    // the queries token.
    $ws_response = $this->wsData->call('boomi_insert', 'post', [], json_encode($insertdata, JSON_UNESCAPED_UNICODE));

    $this->messenger->addStatus($ws_response['Response']);

  }

}
