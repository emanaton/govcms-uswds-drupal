<?php

namespace Drupal\hrsa_custom\Plugin\Block;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Session\AccountInterface;

/**
 * A block to display info above the first page of the OPTN form.
 *
 * @Block(
 *   id = "es_optn_header",
 *   admin_label = @Translation("ES OPTN Header"),
 *   category = @Translation("ES_OPTN"),
 * )
 */
class ESOPTNHeader extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      '#markup' => $this->t('Gracias por su interés en la Red de Obtención y Trasplante de Órganos (OPTN, por sus siglas en inglés). Su voz es esencial mientras trabajamos para garantizar un acceso equitativo a la atención, mejorar los resultados de salud y empoderar a la comunidad de donación y trasplante de órganos en general mediante el suministro de datos de forma transparente. Si bien es posible que no podamos ofrecerle una respuesta directa a sus comentarios, tenga en cuenta que se revisarán y se tomarán en consideración sus aportes, y estos son fundamentales para el éxito de la iniciativa de modernización de la OPTN. Gracias de antemano por su valioso aporte.<br/><br/>'),
    ];
  }

  /**
   * Hide this form on all but the first page of the OPTN webform.
   *
   * This is a low down dirty hack of a code, and I'm no happier to have written
   * it than you are to be reading about it here. Ideally, it would be nice to if
   * there was a way to get the 'current_index' or 'current_page' from webforms,
   * but if that's possible, the way did not present itself to me after quite a
   * bit of deep diving in code. So, with a tear in my eye, I wrote what you see
   * here. Please don't look at git-blame to check who wrote this; I'd prefer to
   * remain anonymous.
   *
   * The basic logic is:
   *  - check to see if this is the right form and that we're in view mode.
   *  - check if the global request is populated (which means we're no longer on
   *    the first page, since every page of the form carries some value with it)
   *  - check if there's an 'op' key set to 'Go Back and Change Order', and if
   *    there's an email key set (which means the user clicked the back button on
   *    the form).
   *  - if these conditions are met, then hide the block.
   *
   * If you can make this better, please do so, and with my blessings, FWIW.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   * @param $return_as_object
   *
   * @return bool|\Drupal\Core\Access\AccessResult|\Drupal\Core\Access\AccessResultAllowed|\Drupal\Core\Access\AccessResultForbidden|\Drupal\Core\Access\AccessResultNeutral
   */
  public function access(AccountInterface $account, $return_as_object = FALSE) {

    if (
      !!($request_all = $GLOBALS['request']->request->all())
      && (
        !array_key_exists('op', $request_all)
        || !array_key_exists('email', $request_all)
        || 'Go Back and Change Order' != $request_all['op']
      )
    ) {
      return AccessResult::forbiddenIf(TRUE)->addCacheableDependency($this);
    }

    // No opinion.
    return AccessResult::allowedIf(TRUE)->addCacheableDependency($this);
  }

}
