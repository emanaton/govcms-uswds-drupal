# Funding Opportunities
This custom module that created Funding Opportunity content type and imports content.  Also provides a Views for an admin page, block and JSON export.

## Requirements/Dependencies
- Contributed modules: facets, feeds, feeds_ex, feeds_tamper, search_api ,search_api_db
  - Search API and Search API modules to be install, enabled and configured.
- Restricted text format should be configured to site specifications.
- Add Funding Opportunity content type to desired workflow.

## Installation
Add module to project.

`composer require hrsa/hrsa_fo`

Enable module.

`drush en hrsa_fo`

**This module is work in progress and not ready for use.**

## Configuration
Navigate to Configuration -> System -> HRSA Funding Opportunities (/admin/config/services/hrsa_funding_opportunities).

Enter SOAP credentials and configuration.
