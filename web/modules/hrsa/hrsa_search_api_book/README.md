# HRSA Search api book

This module adds two custom search_api processors: BookDepth and BookID. With these processors you can add book to
search_api.  This module also makes it possible to have one search block exposed view form that will send the user
to the correct book specific page search.

## How to use

* After install, go to your search index fields (/admin/config/search/search-api/index/{index_name}/fields)
* Click Add fields
* Under General, you should see "Book" and "Book Depth", add both and save changes
* For the changes to show up in the view you have to index the content, go here (http://bphc9.ddev.site/admin/config/search/search-api/index/{index_name})
* Click index now.
* In the View UI for a view using the search_api source, you should now see book id and book depth.
* Add a filter criteria for "Search Book".

## Upgrading To Repo Versions
When upgrading a site to a newer tag/version of this repo, check your current version as compared to the one your going to, and perform any upgrade steps on that site as prescribed here.

### 1.2.1
This module has been updated to make it possible for content editors to create books without developer interaction, and the following pieces of infrastructure are required for that to work.

1. NOTE: DO NOT run this module's update hooks until AFTER completing the following steps
   1. This module's update hook import any existing book menus into the Book Menu created in these steps
1. Add the HRSA Menu Options field to the Book node type
   1. Create Field
      1. Open Structure -> Content Type -> Book Page -> Manage Fields (i.e. /admin/structure/types/manage/book/fields)
      1. Click Add Field
      1. Refer to the Field Ids to Add Section for the fields to be added
      1. Choose the "List (text)" field type
      1. Enter "HRSA Menu Options" for the name (machine name must be "field_hrsa_menu_options")
      1. Click Save
      1. In Value List enter `flatten_top|Set top level menu (the link to the book's front page) on the same level as its immediate children.`
      1. Set Allowed number of values to unlimited
      1. Click Save
      1. Click Save again on the field options page
   1. Click the "Manage Form Display" tab
      1. Drag the "HRSA Menu Options" field so it's just under the "HRSA Book Printable PDF" in the "Top Level Page Only" tab
      1. Change the "HRSA Menu Options" widget type to "Check Boxes/Radio Buttons"
      1. Click Save
   1. Click the "Manage Display" tab
      1. Drage the "HRSA Menu Options" field into the Disabled area
      1. Click Save
1. From the Ryan White site, copy the following from  config/sync/ and import them:
   1. views.view.hrsa_book_search.yml
   1. block.block.booksmenu.yml
   1. search_api.index.books
1. Adjust the Search Block settings
   1. Open Structure -> Block Layout (i.e. admin/structure/block)
   1. If Exposed Book Search Filter Block isn't in First Sidebar already, then add it there
   1. Click Configure for the block
   1. Display Title should be unchecked
   1. Make the Pages field blank
   1. Content type should only have Book Page set
   1. Click Save
1. Add the Book Menu to the first sidebar
   1. Open Structure -> Block Layout (i.e. admin/structure/block)
   1. Add the Book Menu to the First Sidebar region underneath the Search Block settings block
   1. Click Save
1. Adjust the menu available on the Book content type:
   1. Open the Book Content type edit page via Structure -> Content Type -> Book Page (i.e. admin/structure/types/manage/book)
   1. Click the Menu Settings tab
   1. Only Books Menu should be selected in Available Menus
   1. Set Default Parent Link to `<books-menu>`
   1. Click Save

### 1.2.2
n/a

### 1.2.3
n/a

## Field Ids to Add:
   1. field_hrsa_row_content:entity:field_hrsa_featured_content_box:entity:field_hrsa_feature_content_title
   2. field_hrsa_row_content:entity:field_hrsa_featured_content_box:entity:field_hrsa_featured_content_text
   3. field_hrsa_row_content:entity:field_hrsa_paragraphs:entity:field_hrsa_text
   4. field_hrsa_row_content:entity:field_hrsa_paragraphs:entity:field_hrsa_title
   5. field_hrsa_row_content:entity:field_hrsa_text
   6. field_hrsa_row_content:entity:field_text