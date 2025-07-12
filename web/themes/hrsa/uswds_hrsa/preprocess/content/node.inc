<?php

/**
 * @file
 * Node preprocessing.
 */

 use Drupal\Core\Url;
 use Drupal\Core\Link;
 use Drupal\node\Entity\Node;
 use Drupal\Core\Datetime\DrupalDateTime;

function uswds_hrsa_preprocess_node(&$variables) {

  // Create an edit link and make make it available for templates to insert.
  // Link is only populated if the user has edit rights to the node.
  $edit_link = '';
  if (
    array_key_exists('node', $variables)
    && !!($node = $variables['node'])
    && is_object($node)
    && method_exists($node, 'access')
    && $node->access('update')
  ) {
    $url = Url::fromRoute('entity.node.edit_form', ['node' => $node->id()]);
    $link_options = [
      'attributes' => [
        'class' => [
          'edit-link',
          'usa-button',
          'hrsa-edit-link',
        ],
      ],
    ];
    $url->setOptions($link_options);
    $edit_link = Link::fromTextAndUrl('edit', $url);
    echo '';
  }
  $variables['edit_link'] = $edit_link;
}

function uswds_hrsa_preprocess_node__book(&$variables) {
  $variables['depth'] = (
  empty($variables['elements']['#node']->book['depth'])
    ? 0
    : intval($variables['elements']['#node']->book['depth'])
  );
}

function uswds_hrsa_preprocess_menu__sidebar_first__books_menu(&$variables) {
  // Fetch the current page's node object, and confirm that it's a book, and
  // that it's not the parent book level (since this menu isn't displayed there).
  if (
    ($node = \Drupal::routeMatch()->getParameter('node'))
    && $node instanceof \Drupal\node\NodeInterface
    && 'book' == $node->bundle()
    && $node->book['nid'] != $node->book['bid']
  ) {
    // Fetch the option checkeboxes from the book's top-most page, and set those
    // as variables values on this page's menu.
    $book = Node::load($node->book['bid']);
    $values = [];
    foreach ($book->field_hrsa_menu_options->getValue() as $option) {
      $values[] = $option['value'];
    }
    $options_available = options_allowed_values($book->field_hrsa_menu_options->getFieldDefinition()->getFieldStorageDefinition());

    foreach ($options_available as $option_name => $option_description) {
      $variables[$option_name] = in_array($option_name, $values);
    }
  }
}

/**
 * Implements hook_preprocess_HOOK().
 */
function uswds_hrsa_preprocess_node__hrsa_faq(&$variables) {
  $node = $variables['node'];

  // This preprocess is used to give the user access to edit the faq node and adds an attribute class to the edit-link button
  
  $edit_link = '';
  if ($node->access('update')) {
    $url = Url::fromRoute('entity.node.edit_form', ['node' => $node->id()]);
    $link_options = [
      'attributes' => [
        'class' => [
          'edit-link',
          'usa-button',
        ],
      ],
    ];
    $url->setOptions($link_options);
    $edit_link = Link::fromTextAndUrl('edit', $url);
  }
  $variables['edit_link'] = $edit_link;

  //This portion of code creates a timestamp flag for the hrsa date last reviewed field. 
  $num_of_days = 7;
  $created_date = DrupalDateTime::createFromTimestamp($node->getCreatedTime());
  $changed_date = DrupalDateTime::createFromTimestamp(strtotime($node->field_hrsa_date_last_reviewed->value));
  $today = DrupalDateTime::createFromDateTime(new \DateTime());
  $variables['new'] = $created_date->diff($today)->days < $num_of_days;
  $variables['updated'] = $changed_date->diff($today)->days < $num_of_days;
  if ($variables['new'] || $variables['updated']) {
    $variables['#cache']['tags'][] = 'node:' . $node->id();
    $variables['#cache']['max-age'] = 0;
  }
}
