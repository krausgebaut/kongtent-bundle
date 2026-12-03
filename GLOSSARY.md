# kongtent-bundle

The language of the bundle that reads contents out of kongtent and renders their blocks in a Symfony site.

## Language

**Block**:
One piece of a content's body—a paragraph, a heading, a picture, a list. A block marks structure, never appearance; how it looks is the site's, in its own version of the block's template.
_Avoid_: component, element

**Channel**:
What one site reads out of kongtent. It answers to its key, which travels with every call.
_Avoid_: feed, tenant

**Content**:
One entry kongtent hands out, with its headline, teaser, date and blocks. A content out of the list is a summary and carries no blocks; only a content asked for by its slug carries them.
_Avoid_: article, post

**Details block**:
A term list—names with their values—rendered as `<dl>`. Not the HTML `<details>` element, despite the name kongtent gives it.
_Avoid_: details element, disclosure

**Last good answer**:
The copy of the latest answer that could be read, standing in when kongtent cannot be read. It lives as long as the site's cache pool.
_Avoid_: fallback, stale cache

**Listed**:
Whether a content stands in the list. A content that is not listed is read by its slug alone.
_Avoid_: hidden, unpublished

**Recording**:
A file that answers in kongtent's place in a test, `list.json` for the list and `<slug>.json` for one content.
_Avoid_: fixture, mock

**Slug**:
The name kongtent gives a content: lower-case letters and digits between single hyphens. The site places it in its own addresses.
_Avoid_: id, path
