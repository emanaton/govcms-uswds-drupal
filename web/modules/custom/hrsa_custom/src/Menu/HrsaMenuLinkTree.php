<?php

namespace Drupal\hrsa_custom\Menu;

use Drupal\Core\Menu\MenuLinkTree;

/**
 * Add custom MenuLinkTree class so we can use our own MenuTreeStorage class.
 * The goal is to cutomize MenuTreeStorage dependency of MenuLinkTree class, in
 * order to do that, we need to have control over MenuLinkTree's dependencies.
 * This class is a dependency of HrsaMenuBlock which itself is a subclass of
 * MenuBlock from menu_block module.
 *
 * No changes to this class except for changing MenuTreeStorage dependency to
 * HrsaMenuTreeStorage.
 */
class HrsaMenuLinkTree extends MenuLinkTree {
}
