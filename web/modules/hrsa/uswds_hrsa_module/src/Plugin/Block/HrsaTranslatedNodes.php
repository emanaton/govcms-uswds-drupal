<?php

namespace Drupal\uswds_hrsa_module\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\taxonomy\Entity\Term;
use Drupal\Core\Render\Markup;

/**
 * Provides a block that links to translated nodes.
 *
 * @Block(
 *   id = "hrsa_translated_nodes",
 *   admin_label = @Translation("HRSA Translated Nodes"),
 *   category = @Translation("HRSA"),
 *   label = @Translation("HRSA Translated Nodes")
 * )
 */
class HrsaTranslatedNodes extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $node = \Drupal::routeMatch()->getParameter('node');

    $url_options = [
      'attributes' => [
        'class' => [
          'usa-button',
          'hrsa-trans-button',
        ],
      ],
    ];

    if (
      // Check if the entity for the current page has the HRSA Translated Nodes
      // field, and that the field is populated.
      !!$node
      && $node->hasField('field_hrsa_translated_nodes')
      && !!($value = $node->field_hrsa_translated_nodes->getValue())
      && 0 < count($value)

      // For now, we're just getting the first value from the possible values
      // and creating a link to that. Later, we'll provide a menu if there's
      // more than one language of translated nodes provided.
      && !!($trans = Paragraph::load($value[0]['target_id']))

      // "field_hrsa_node_language" is a required field, so it should always be there
      && !!($language = $trans->field_hrsa_node_language->getValue())
      && !!($language = $language[0]['target_id'])
      && !!($language = Term::load($language)->getName())

      // "field_reference_type" is a required field, so it should always be
      // there, but juuuust in case, default to 'lookup'
      && (
        (
          !!($type = $trans->field_reference_type->getValue())
          && !empty($type[0]['value'])
          && ($type = $type[0]['value'])
        )
        || ($type = 'lookup')
      )

      && (
        // For a node reference field, look up the nid and construct a URL from it
        (
          'lookup' == $type
          && !!($url = $trans->field_hrsa_translated_node->getValue())
          && !!($url = $url[0]['target_id'])
          && !!($url = Url::fromRoute('entity.node.canonical', ['node' => $url]))
        )
        // For a straight-up link field, just take the internal link provided.
        || (
          'path' == $type
          && !!($url = $trans->field_hrsa_translated_link->first())
          && !!($url = $url->getUrl())
        )
      )

    ) {
      $url->setOptions($url_options);
      $return = Link::fromTextAndUrl($language, $url)->toRenderable();
    }

    if (
      !!$node
      && 1 < count($node->getTranslationLanguages())
    ) {
      foreach ($node->getTranslationLanguages() as $lang) {
        if (
          // If the node being displayed is in this langauge, then skip it
          $lang->getID() == $node->language()->getID()

          // If the node is unpublished in this language, then skip it
          || (
            !!($lang_check = $node->getTranslation($lang->getID()))
            && !!($lang_check = $lang_check->status->getValue())
            && ($lang_check = reset($lang_check))
            && array_key_exists('value', $lang_check)
            && !$lang_check['value']
          )
        ) {
          continue;
        }

        $url_options['language'] = $lang;
        $url = \Drupal\Core\Url::fromRoute('<current>')->setOptions($url_options);
        $language = t($lang->getName(), [], ['langcode' => $lang->getId()]);
        $language = t(
          '<span lang="@langcode" xml:lang="@langcode" role="button">@language</span>',
          [
            '@langcode' => $lang->getId(),
            '@language' => $language,
          ]
        );

        $return = Link::fromTextAndUrl($language, $url)->toRenderable();
        break;
      }
    }

    if (!empty($return)) {
      return $return;
    }

    return [
      '#markup' => $this->t(''),
    ];
  }

  /**
   * {@inheritdoc}
   *
   * Keeping this code in place but commented out so that it's handy to
   * restore during future troubleshooting/updating.
   *
   * When this is active, the block will regenerate on every page load.
   */
  public function getCacheMaxAge() {
    return 0;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    // On node view pages, set the caching to invalidate the block based on the
    // node's ID.
    if ($node = \Drupal::routeMatch()->getParameter('node')) {
      return Cache::mergeTags(parent::getCacheTags(), array('node:' . $node->id()));
    } else {
      //Return default tags instead.
      return parent::getCacheTags();
    }
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    // If the route cache context isn't set, then the node cache when be set to
    // clear.
    return Cache::mergeContexts(parent::getCacheContexts(), array('route'));
  }
}
