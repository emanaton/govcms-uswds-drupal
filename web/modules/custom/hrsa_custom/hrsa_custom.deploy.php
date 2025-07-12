<?php

use Drupal\paragraphs\Entity\Paragraph;

/**
 * Set paragraph styles for existing paragraph
 */
function hrsa_custom_deploy_0001_paragraph_style() {
  // Homepage - news
  _hrsa_set_paragraph_style(5087, 'container', [
    'size--fluid-width',
    'container--x-padding-none',
    'container--y-padding-none'
  ]);

  // Homepage - feature
  _hrsa_set_paragraph_style(5083, 'container', [
    'size--fluid-width',
    'container--x-padding-none',
    'container--y-padding-none'
  ]);

  // Oral health - oral health topics
  _hrsa_set_paragraph_style(1954, 'container', [
    'size--fluid-width',
    'container--x-padding-none',
    'container--y-padding-none'
  ]);

  // Rural health - explore
  _hrsa_set_paragraph_style(3048, 'container', [
    'size--fluid-width',
    'container--x-padding-none',
    'container--y-padding-none'
  ]);

  // Tribal affairs - explore
  _hrsa_set_paragraph_style(3301, 'container', [
    'style--promoted-block',
    'container--x-padding-small',
    'size--full-width',
    'background--blue'
  ]);

  // Provider relief - explore
  _hrsa_set_paragraph_style(3059, 'container', [
    'style--promoted-block',
    'container--x-padding-small',
    'size--full-width',
    'background--blue'
  ]);
}

/**
 * Sets values paragraph style field for paragraph
 *
 * @param int $pid
 * @param string $container
 * @param array $styles
 * @return void
 */
function _hrsa_set_paragraph_style(int $pid, string $container, array $styles): void {
  if (
    ($p = Paragraph::load($pid))
    && ($p->hasField('field_paragraph_style'))
  ) {
    $p->field_paragraph_style->wrapper = $container;
    $p->field_paragraph_style->style = serialize($styles);
    $p->save();
  }
}
