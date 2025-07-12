<?php

namespace Drupal\hrsa_custom\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\hrsa_custom\Plugin\Derivative\HrsaMenuBlock as DerivativeHrsaMenuBlock;
use Drupal\menu_block\Plugin\Block\MenuBlock;
use Drupal\system\Form\SystemMenuOffCanvasForm;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Custom menu blocks to utilize our own MenuLinkTree class
 */
#[Block(
  id: "hrsa_menu_block",
  admin_label: new TranslatableMarkup("HRSA Menu"),
  category: new TranslatableMarkup("Menus"),
  deriver: DerivativeHrsaMenuBlock::class,
  forms: [
    'settings_tray' => SystemMenuOffCanvasForm::class,
  ]
)]
class HrsaMenuBlock extends MenuBlock {
  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);

    /**
     * Overrides MenuLinkTree class with our own HrsaMenuLinkTree class, in order
     * to use our own menu storage class in order to have great control over
     * menu loading, caching and loggin.
     */
    $instance->menuTree = $container->get('hrsa_custom.menu.link_tree');

    return $instance;
  }
}
