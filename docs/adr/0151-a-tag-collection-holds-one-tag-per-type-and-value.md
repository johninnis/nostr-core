# 151. A tag collection holds one tag per type and value

## Status

Accepted

## Context

NIP-01: "The first element of the tag array is referred to as the tag _name_ or _key_ and the second as the tag _value_." and "All elements after the second do not have a conventional name." For some tags those later elements only help a reader find the target: an `e` tag's are a recommended relay URL and the author's pubkey, and a `p` tag's a recommended relay URL. NIP-01 neither allows nor forbids repeating a tag.

For the tags this package writes one at a time, the name and value say what the tag names:

- the content tagger's tags, `ContentReferenceTagBuilder`. Each `nostr:` mention in the content adds its author's `p` tag (NIP-27) and its quote's `q` tag (NIP-18, ADR-0088), and each hashtag adds a `t` tag (NIP-24, nostr-adrs ADR-0071). nostr-adrs ADR-0076 decides for every implementation that, among those tags, "a tag whose name and first value match an earlier content tag replaces it", and that the one tag is written where the content last names it.
- the `d` tag an addressable draft gains when it has none (NIP-01, nostr-adrs ADR-0007).

If adding a tag only appended, each of these builders would search for an earlier tag with the same name and value and take it out first, and one that forgot would write a duplicate.

Not every tag works this way. A NIP-65 `r` tag carries a `read` or `write` marker after its value (nostr-adrs ADR-0108), and a NIP-10 `e` tag a `root` or `reply` marker. Two such tags with the same value say different things, so replacing on name and value would lose one of them.

## Decision

`TagCollection::add` returns a collection with every tag of the same name and value removed and the new tag at the end. A collection built up through `add` never holds two tags with the same name and value.

`add` is for tags whose name and value are the whole of what they name, the ones above. A tag that carries meaning after its value, such as a marked `e` or `r` tag, is built through the constructor, as `RumourFactory` builds a reply's thread tags.

The method keeps the name `add`. A one-line fence on the method points here, and `TagCollectionTest` pins the behaviour.

## Consequences

- No content tag is written twice, and no builder needs its own check for a duplicate.
- The tag added last decides its position and its hints. A builder that must keep an earlier tag's hints merges them into the tag it adds, as `ContentReferenceTagBuilder` does (ADR-0088, nostr-adrs ADR-0076).
- A collection built by the constructor or by `merge` keeps the tags as given, duplicates included. That is how an event read from the wire keeps the tags it was sent.
- Do not make `add` append without replacing. Do not build a marked `e` or `r` tag through `add`: a second tag for the same event or relay would replace the first, marker and all.
