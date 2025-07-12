<?php

namespace Drupal\hrsa_fo\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Returns responses for hrsa_fo routes.
 */
class HrsaFoController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function build() {

    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

  /**
   * Returns XML.
   *
   * @return array
   */
  public function export_xml() {

//    include_once(drupal_get_path('module', 'hrsa_fo') . '/includes/fo_feeds.egis_xml.inc');

    /* @var \Drupal\hrsa_fo\HrsaEgisXmlClass $HrsaEgisXmlClass */
    $build_xml = \Drupal::service('hrsa_fo.manager')->fo_feeds_get_funding_cycles_xml();

    if ($build_xml) {
      $build = new Response();
      $build->setContent($build_xml);
      $build->headers->set('Content-Type', 'text/xml');
    }
    else {
      $build['content'] = [
        '#type' => 'item',
        '#markup' => $this->t('Could not redirect to XML.  Check the logs.'),
      ];
    }

    return $build;
  }

  /**
   * Returns XML.
   *
   * @return array
   */
  public function export_csv() {
    \Drupal::service('hrsa_fo.manager')->fo_feeds_output_funding_cycles_csv();
  }

}
