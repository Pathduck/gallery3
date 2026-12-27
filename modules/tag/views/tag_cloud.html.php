<?php defined("SYSPATH") or die("No direct script access.") ?>
<ul>
  <?php foreach ($tags as $tag): ?>
  <li class="size<?=(int)(($tag->count / $max_count) * 7) ?>">
    <a title="<?= $tag->count ?> photos" href="<?= $tag->url() ?>"><?= html::clean($tag->name) ?></a>
  </li>
  <?php endforeach ?>
</ul>
