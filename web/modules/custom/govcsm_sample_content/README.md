# GovCSM Sample Content Module

This module provides sample content for demonstrating theming elements in the GovCSM USWDS theme.

## Purpose

This module creates sample pages and articles that showcase various content types, typography, and layout elements to help developers and site builders see how the theme renders different types of content.

## Installation

1. Enable the module: `drush en govcsm_sample_content`
2. Sample content will be automatically created upon installation

## Removal

To remove the sample content:
1. Uninstall the module: `drush pmu govcsm_sample_content`
2. All sample content created by this module will be automatically removed

## Content Created

### Pages
- About Us
- Services
- Contact Information

### Articles
- Welcome to Our Sample Site (promoted, sticky)
- Sample News Article (promoted)
- Theme Demonstration Post (promoted)

### Menu Items
- Main menu links for key pages

## Customization

To modify the sample content, edit the `_govcsm_sample_content_create_sample_data()` function in the `.install` file.
