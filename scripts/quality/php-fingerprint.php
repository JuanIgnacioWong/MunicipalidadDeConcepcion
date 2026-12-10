<?php
/** Compare PHP instructions independently of formatting and comments; CLI only. */
if ('cli' !== PHP_SAPI) {
    exit(1);
}
$out = array();
foreach (array_slice($argv, 1) as $filename) {
    $tokens = array();
    foreach (token_get_all(file_get_contents($filename), TOKEN_PARSE) as $token) {
        if (is_array($token)) {
            if (in_array($token[0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT, T_INLINE_HTML), true)) {
                continue;
            }
            $value = $token[0] === T_INLINE_HTML ? preg_replace('/\s+/', ' ', $token[1]) : $token[1];
            if (in_array($token[0], array(T_OPEN_TAG, T_CLOSE_TAG), true)) {
                $value = trim($value);
            }
            $tokens[] = array($token[0], $value);
        } else {
            $tokens[] = $token;
        }
    }
    // Trailing commas are formatting in the project's PHP 8.2+ target.
    $tokens = array_values(array_filter($tokens, static function ($token, $index) use ($tokens) {
        return !(',' === $token && in_array($tokens[$index + 1] ?? null, array(')', ']'), true));
    }, ARRAY_FILTER_USE_BOTH));
    $out[$filename] = hash('sha256', serialize($tokens));
}
echo json_encode($out, JSON_THROW_ON_ERROR);
