<?php snippet('header') ?>

<main>
  <?php if ($image = $page->robot_img()->toFile()): ?>
	<img src="<?= $image->url() ?>" alt="<?= $image->alt()->esc() ?>">
  <?php endif ?>
  <p class="entry"><?= $page->robot_entry() ?></p>
  <p class="metadata">location:<br><?= $page->robot_location() ?></p>
  <p class="metadata">author:<br><?= $page->author_entry() ?></p>
  <p class="metadata">date:<br> 

   <?php if ($page->date()->isNotEmpty()): ?>
              <time datetime="<?= $page->date()->toDate('Y-m-d') ?>">
                <?= $page->date()->toDate('l, F j, Y \a\t H:i') ?>
              </time>
            <?php endif ?>
  </p>
    
      </header>

      
      <?php if($page->tags()->isNotEmpty()): ?>
        <?php if (!$page->hide_tags()->toBool()): ?>
          <div class="post-tags">
            <?php 
            $tags = $page->tags()->split();
            $lastIndex = count($tags) - 1;
            foreach($tags as $index => $tag): ?>
              <a href="<?= url('tags') ?>#<?= str::slug($tag) ?>"><?= html($tag) ?></a><?= ($index !== $lastIndex) ? ', ' : '' ?>
            <?php endforeach ?>
          </div>
        <?php endif ?>
      <?php endif ?>

      <?php if($page->related()->isNotEmpty()): ?>
        <div class="related">
          <?php foreach($page->related()->toPages() as $post): ?>
            <?php if($post->isListed()): ?>
              <a href="<?= $post->url() ?>" class="small-color-block" style="background-color: <?= $post->color() ?>" title="<?= $post->title() ?>"></a>
            <?php endif ?>
          <?php endforeach ?>
        </div>
      <?php endif ?>

    </article>


</main>

<?php snippet('footer') ?>
