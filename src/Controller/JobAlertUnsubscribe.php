<?php

namespace Drupal\bhcc_jobs_search\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\wsdata\WSDataService;
use Drupal\Core\Messenger\MessengerInterface;
use Symfony\Component\HttpFoundation\Request;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Job alert unsubscribe controller.
 */
class JobAlertUnsubscribe extends ControllerBase implements ContainerInjectionInterface {

  /**
   * WS Data service.
   *
   * @var Drupal\wsdata\WSDataService
   */
  protected $wsData;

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
   * @param Drupal\Core\Messenger\MessengerInterface $messenger
   *   Messenger service.
   */
  public function __construct(WSDataService $ws_data, MessengerInterface $messenger) {
    $this->wsData = $ws_data;
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('wsdata'),
      $container->get('messenger')
    );
  }

  /**
   * Job alert unsubcribe content method.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   Syfony request service.
   *
   * @return array
   *   Build array.
   */
  public function content(Request $request) {

    $unsub_message = '';

    // Get query string.
    $query_vars = $request->query->all();

    if (isset($query_vars['ui'])) {
      $unsub_ui = $query_vars['ui'];

      $insertdata = [
        "UI" => $unsub_ui,
      ];

      $ws_response = $this->wsData->call('boomi_unsub', 'post', [], json_encode($insertdata, JSON_UNESCAPED_UNICODE));

      $unsub_message = $ws_response['Response'];

      $this->messenger->addStatus($unsub_message);

    }
    else {

      $unsub_message = $this->t('There has been an error');

      $this->messenger->addStatus($unsub_message);

    }

    return [
      '#type' => 'markup',
      '#markup' => $unsub_message,
    ];

  }

}
