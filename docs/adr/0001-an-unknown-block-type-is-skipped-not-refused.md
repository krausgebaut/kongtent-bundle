# An unknown block type is skipped, not refused

A block of a type the bundle does not know is left out of the content and logged as an error; the rest of the content stands.

A site pins a commit of the bundle in its `composer.lock` and moves only when it runs `composer update`, while kongtent can offer a new type the moment it is built. Refusing the content would hold every text that uses the new type on its last good answer, or answer 500 where none exists, until each site has updated. Skipping it costs the one block, and the error in the log names it.
