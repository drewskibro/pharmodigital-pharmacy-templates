<?php
/**
 * Add one inline link to already escaped HTML, preserving its original bytes.
 */
function bp_text_link( $escaped_html, $words, $path ) {
    $words = html_entity_decode( $words, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    if ( '' === $words ) {
        return $escaped_html;
    }

    // Keep tags (including quoted attributes) and comments separate from text.
    $parts = preg_split( '~(<!--.*?(?:-->|$)|<!\[CDATA\[.*?(?:\]\]>|$)|</?[a-z][a-z0-9:-]*(?=[\s/>])(?:[^<>"\x27]++|"[^"]*"|\x27[^\x27]*\x27)*>|<![^>]*>)~is', $escaped_html, -1, PREG_SPLIT_DELIM_CAPTURE );
    $word_chars = '[\p{L}\p{M}\p{N}\p{Pc}]';
    $phrase = '~(?<!' . $word_chars . ')' . preg_quote( $words, '~' ) . '(?!' . $word_chars . ')~u';
    $inside_anchor = false;

    foreach ( $parts as $index => $part ) {
        if ( $index % 2 ) {
            if ( preg_match( '~^<(/?)a(?=[\s/>])~i', $part, $tag ) ) {
                $inside_anchor = '' === $tag[1];
            }
            continue;
        }

        $plain_text = html_entity_decode( $part, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
        if ( $inside_anchor || ! preg_match_all( $phrase, $plain_text, $matches, PREG_OFFSET_CAPTURE ) ) {
            continue;
        }

        // Map decoded byte boundaries around entities back to their escaped offsets.
        $offsets = array();
        $plain_offset = 0;
        foreach ( preg_split( '/(&#(?:[0-9]+|[xX][a-fA-F0-9]+);|&[a-zA-Z][a-zA-Z0-9]*;)/', $part, -1, PREG_SPLIT_DELIM_CAPTURE ) as $chunk_index => $chunk ) {
            $length = strlen( html_entity_decode( $chunk, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
            if ( $chunk_index % 2 && $length !== strlen( $chunk ) ) {
                $offsets[] = array( $plain_offset, $plain_offset + $length, strlen( $chunk ) - $length );
            }
            $plain_offset += $length;
        }

        foreach ( $matches[0] as list( $matched, $start ) ) {
            $end = $start + strlen( $matched );
            $escaped_start = $start;
            $escaped_end = $end;
            foreach ( $offsets as list( $entity_start, $entity_end, $extra_bytes ) ) {
                if ( ( $entity_start < $start && $start < $entity_end ) || ( $entity_start < $end && $end < $entity_end ) ) {
                    continue 2;
                }
                if ( $entity_end <= $start ) {
                    $escaped_start += $extra_bytes;
                }
                if ( $entity_end <= $end ) {
                    $escaped_end += $extra_bytes;
                }
            }

            $length = $escaped_end - $escaped_start;
            $link = '<a class="bp-text-link" href="' . esc_url( home_url( $path ) ) . '">'
                . substr( $part, $escaped_start, $length ) . '</a>';
            $parts[$index] = substr_replace( $part, $link, $escaped_start, $length );
            return implode( '', $parts );
        }
    }

    return $escaped_html;
}
