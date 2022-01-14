<?php
/**
 * @file
 * Contains \Drupal\bhcc_jobs_search\Controller\JobAlertUnsubscribe
 */

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\Markup;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class JobAlertUnsubscribe extends ControllerBase implements ContainerInjectionInterface {

  /**
   * Messenger Service.
   *
   * @var Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructor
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

  public function content() {

	$unsub_message = '';

	if(isset($_GET['ui'])) {
	  $unsub_ui = $_GET['ui'];

	  $insertdata = Array(
	    "UI" => $unsub_ui
	  );

	  $wsdata = \Drupal::service('wsdata');

	  $ws_response = $wsdata->call('boomi_unsub', 'post', Array(), json_encode($insertdata, JSON_UNESCAPED_UNICODE));

	  $unsub_message = $ws_response['Response'];

	  $this->messenger->addStatus($unsub_message);

	} else {

      $unsub_message = t('There has been an error');

	  $this->messenger->addStatus($unsub_message);

    }

    return [
	  '#type' => 'markup',
	  '#markup' => $unsub_message
    ];

  }
}
