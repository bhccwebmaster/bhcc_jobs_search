<?php

namespace Drupal\bhcc_jobs_search\EventSubscriber;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\localgov_core\Event\PageHeaderDisplayEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Set page title.
 *
 * @package Drupal\bhcc_jobs_search\EventSubscriber
 */
class PageHeaderSubscriber implements EventSubscriberInterface {

  /**
   * Route match service.
   *
   * @var \Drupal\Core\Routing\RouteMatchInterface
   */
  protected $routeMatch;

  /**
   * Constructs a Jobs Search PageHeaderSubcriber.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   Route match service.
   */
  public function __construct(RouteMatchInterface $route_match) {
    $this->routeMatch = $route_match;
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [
      PageHeaderDisplayEvent::EVENT_NAME => ['setPageHeader', 0],
    ];
  }

  /**
   * Set page title and lede.
   */
  public function setPageHeader(PageHeaderDisplayEvent $event) {

    // Get the route name and split into components.
    $route_name_parts = explode('.', $this->routeMatch->getRouteName());

    // If this is not a job search route, and no second part,
    // then don't alter the header.
    if ($route_name_parts[0] != 'bhcc_jobs_search' && !empty($route_name_parts[1])) {
      return;
    }

    // Switch based on the second part of the route name.
    // Add a lede based on which controller is being viewed.
    // @todo These should be configurable / editable in future.
    switch ($route_name_parts[1]) {
      case 'openvacancies':
      case 'searchpage':
      case 'redeployment_openvacancies':
      case 'redeployment_searchpage':
        $lede = 'Job opportunities at Brighton & Hove City Council, including vacancies in social work and education.';
        break;

      case 'jobdetails':
        $lede = 'Find out more and apply for this position below';
        break;

      default:
        $lede = '';
    }

    // Output the lede if set.
    if (!empty($lede)) {
      $event->setLede([
        '#type' => 'html_tag',
        '#tag' => 'p',
        '#value' => $lede,
      ]);
    }

  }

}
