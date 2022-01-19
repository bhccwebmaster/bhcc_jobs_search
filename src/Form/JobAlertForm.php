<?php

namespace Drupal\bhcc_jobs_search\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Component\Utility\HTML;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Allows users to sign up for job alerts.
 */
class JobAlertForm extends FormBase implements ContainerInjectionInterface {

  /**
   * Messenger Service.
   *
   * @var Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructor.
   *
   * @param Drupal\Core\Messenger\MessengerInterface $messenger
   *   Messenger service.
   */
  public function __construct(MessengerInterface $messenger) {
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('messenger')
     );
  }

  /**
   * @inheritdoc
   */
  public function getFormId() {
    return 'bhcc_jobs_search_job_alert_form';
  }

  /**
   * @inheritdoc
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

    if (isset($_GET['category'])) {
      $getcategory = trim(HTML::escape($_GET['category']));
    }

    if (isset($_GET['job_type'])) {
      $getcontract = trim(HTML::escape($_GET['job_type']));
    }

    if (isset($_GET['keywords'])) {
      $getkeywords = trim(HTML::escape($_GET['keywords']));
    }

    if (isset($_GET['custom_fields']['0']['value'])) {
      $getpattern = trim(HTML::escape($_GET['custom_fields']['0']['value']));
    }

    if (isset($_GET['custom_fields']['1']['value'])) {
      $getsalary = trim(HTML::escape($_GET['custom_fields']['1']['value']));
    }

    $textcategory = '';
    $textpattern = '';
    $textcontract = '';
    $textkeywords = '';
    $textsalary = '';

    $displaycontract = \Drupal::service('bhcc_jobs_search.display_contract');

    if ($getkeywords) {
      $textkeywords = str_replace("+", " ", $getkeywords);
    }
    else {
      $textkeywords = 'All';
    }

    if ($getcategory) {
      $textcategory = $displaycontract->display_category($getcategory);
    }
    else {
      $textcategory = 'All';
    }

    if ($getpattern) {
      $textpattern = $displaycontract->display_pattern($getpattern);
    }
    else {
      $textpattern = 'All';
    }

    if ($getsalary) {
      $textsalary = $displaycontract->display_salary($getsalary);
    }
    else {
      $textsalary = 'All';
    }

    if ($getcontract) {
      $textcontract = $displaycontract->display_contract($getcontract);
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
      '#title' => t('Email address'),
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
      '#title' => t('Frequency'),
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
      '#title' => t('I consent to my data being used to send me job alerts'),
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
   * (@inheritdoc)
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $email_val = $form_state->getValue('email');
    if ($email_val == NULL) {
      $form_state->setErrorByName('email', t('Please enter an email address'));
      return;
    }

    // Check email is valid using email validator service.
    $drupal_email_valid = \Drupal::service('email.validator')->isValid($email_val);

    // Check email is valid using regex.
    // @todo add a new validator service and use that.
    $regex_email_valid = preg_match("/\w+(['.-]?\w+)*@\w+(['.-]?\w+)*(.\w{2,16})+/", $email_val);

    // Set error if either service indicates email is invalid.
    if (!$drupal_email_valid || !$regex_email_valid) {
      $form_state->setErrorByName('email', t('The email address %mail is not valid', ['%mail' => $email_val]));
      return;
    }

    $frequency_val = $form_state->getValue('frequency');
    if ($frequency_val == NULL) {
      $form_state->setErrorByName('frequency', t('Please select a frequency'));
      return;
    }
    $consent_val = $form_state->getValue('consent');
    if ($consent_val == NULL) {
      $form_state->setErrorByName('consent', t('Please confirm your consent'));
      return;
    }
  }

  /**
   * @inheritdoc
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {

    $insertemail = trim(HTML::escape($form_state->getValue('email')));
    $insertfrequency = $form_state->getValue('frequency');

    $insertcategory = '';
    $insertpattern = '';
    $insertcontract = '';
    $insertkeywords = '';
    $insertpattern = '';
    $insertsalary = '';

    if (isset($_GET['category'])) {
      $insertcategory = trim(HTML::escape($_GET['category']));
    }

    if (isset($_GET['job_type'])) {
      $insertcontract = trim(HTML::escape($_GET['job_type']));
    }

    if (isset($_GET['keywords'])) {
      $insertkeywords = trim(HTML::escape($_GET['keywords']));
    }

    if (isset($_GET['custom_fields']['0']['value'])) {
      $insertpattern = trim(HTML::escape($_GET['custom_fields']['0']['value']));
    }

    if (isset($_GET['custom_fields']['1']['value'])) {
      $insertsalary = trim(HTML::escape($_GET['custom_fields']['1']['value']));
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

    // $insertdata = Array("Email_Address" => $insertemail, "Keyword" => 'test');
    $wsdata = \Drupal::service('wsdata');

    // Call Tribepad search webservice with URL paramters passed as the queries token.
    // $wsdata->call('boomi_insert', 'post', Array(), json_encode($insertdata, JSON_UNESCAPED_UNICODE));.
    $ws_response = $wsdata->call('boomi_insert', 'post', [], json_encode($insertdata, JSON_UNESCAPED_UNICODE));

    $this->messenger->addStatus($ws_response['Response']);

  }

}
