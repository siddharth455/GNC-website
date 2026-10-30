<?php
/**
 * common/related-posts.php
 * ---------------------------------------------------------------------------
 * "You May Also Like" cards for the blog-post sidebar.
 *
 * The cards come from the same $posts list that drives /blog (blog.php), newest
 * first, so the strip stays current by itself whenever a post is added there.
 * The post being read is left out.
 *
 *     <?php require_once __DIR__ . '/common/related-posts.php'; gnc_related_posts(); ?>
 */

if (!function_exists('gnc_related_posts')) {

    function gnc_related_posts($limit = 4)
    {
        try {
            // Load blog.php in its own scope so its variables don't leak into the page.
            $posts = (function () {
                $posts = [];
                require __DIR__ . '/../blog.php';
                return $posts;
            })();
            if (!is_array($posts) || !$posts) {
                return;
            }

            usort($posts, function ($a, $b) {
                return strtotime($b['date']) - strtotime($a['date']);
            });

            $current = function_exists('gnc_canonical_path')
                ? strtolower(ltrim(gnc_canonical_path(), '/'))
                : strtolower(basename($_SERVER['SCRIPT_NAME'] ?? '', '.php'));

            $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

            $shown = 0;
            foreach ($posts as $post) {
                if (strtolower($post['url']) === $current) {
                    continue;
                }
                $author = isset($post['author']['name']) ? $post['author']['name'] : 'GNC Dehradun';
?>
          <a class="suggest-card" href="<?= $e($post['url']) ?>">
            <img class="sc-image" src="<?= $e($post['image']) ?>" alt="<?= $e($post['title']) ?>" width="auto" height="auto" loading="lazy">
            <div class="sc-title"><?= $e($post['title']) ?></div>
            <div class="sc-meta"><?= $e($author) ?> • <?= $e(date('j M Y', strtotime($post['date']))) ?></div>
          </a>
<?php
                if (++$shown >= $limit) {
                    break;
                }
            }
        } catch (Throwable $err) {
            error_log('gnc_related_posts: ' . $err->getMessage());
        }
    }
}
