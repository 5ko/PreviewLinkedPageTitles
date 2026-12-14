<?php if (!defined('PmWiki')) exit();
/**
 *  PreviewLinkedPageTitles
 *
 *  Written by Petko Yotov 2026    www.pmwiki.org/Petko
 *
 *  This text is written for PmWiki; you can redistribute it and/or modify
 *  it under the terms of the MIT License.
 */
$RecipeInfo['PreviewLinkedPageTitles']['Version'] = '2026-12-14';

InsertEditFunction('PreviewLinkedPageTitles', '<');
InsertEditFunction('PreviewLinkedPageTitles', '>');

function PreviewLinkedPageTitles($pagename, &$page, &$new) {
  global $LinkPageShortFmt, $IsPagePosted;
  if (!$LinkPageShortFmt) return;
  static $J = '';
  $text = MarkupEscape($new['text']);
  if (! $J) { # first call, clear +!titles
    $keys = array_keys($LinkPageShortFmt);
    foreach($keys as &$k) $k = preg_quote($k, '/');
    $J = implode('|', $keys);
    $rx = "/(?>(\\[\\[[^|\\]]*\\|\\s*(?:$J))) *!.*?(\\]\\])/";
    $text = preg_replace($rx, '$1$2', $text);
  }
  else { # last call, populate +!titles
    $rx = "/(?>\\[\\[([^|\\]]*)\\|\\s*)($J)\\s*\\]\\]/";
    $text = preg_replace_callback($rx, function($m) use ($pagename) {
      $link = MakeLink($pagename,$m[1],$m[2]);
      $ra = ['/\\s+/'=>' ', '/\\]/'=>'] '];
      $t = PPRA($ra, strip_tags($link));
      return "[[{$m[1]}|{$m[2]}!$t]]";
    }, $text);
  }
  $new['text'] = MarkupRestore($text);
}

