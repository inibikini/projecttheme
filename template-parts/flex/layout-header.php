<?php
$greeting = get_sub_field('greeting');
$title = get_sub_field('title');
$text = get_sub_field('text');
$background_video = get_sub_field('background_video');
$background_video_url = is_array($background_video) && !empty($background_video['url']) ? $background_video['url'] : '';
$background_video_type = is_array($background_video) && !empty($background_video['mime_type']) ? $background_video['mime_type'] : '';
$background_video_mode_sources = null;

if (is_front_page()) {
  $upload_dir = wp_upload_dir();
  $dark_video_path = trailingslashit($upload_dir['basedir']) . 'theme-videos/dark_mode_video.mp4';
  $light_video_path = trailingslashit($upload_dir['basedir']) . 'theme-videos/light_mode_video.mp4';

  if (file_exists($dark_video_path) && file_exists($light_video_path)) {
    $background_video_mode_sources = [
      'dark' => add_query_arg('ver', filemtime($dark_video_path), trailingslashit($upload_dir['baseurl']) . 'theme-videos/dark_mode_video.mp4'),
      'light' => add_query_arg('ver', filemtime($light_video_path), trailingslashit($upload_dir['baseurl']) . 'theme-videos/light_mode_video.mp4'),
    ];
  }
}
$cta = get_sub_field('cta');

$cta_url = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="page-header">
  <?php if ($background_video_url) : ?>
    <video class="page-header__video" autoplay muted loop playsinline preload="metadata" aria-hidden="true" tabindex="-1"<?php if ($background_video_mode_sources) : ?> data-dark-src="<?php echo esc_url($background_video_mode_sources['dark']); ?>" data-light-src="<?php echo esc_url($background_video_mode_sources['light']); ?>"<?php endif; ?>>
      <?php if (!$background_video_mode_sources) : ?>
        <source src="<?php echo esc_url($background_video_url); ?>"<?php if ($background_video_type) : ?> type="<?php echo esc_attr($background_video_type); ?>"<?php endif; ?>>
      <?php endif; ?>
    </video>
  <?php endif; ?>
  <div class="page-header__content">
    <?php if ($greeting) : ?>
      <p class="page-header__greeting"><?php echo esc_html($greeting); ?></p>
    <?php endif; ?>

    <?php
    $normalized_title = strtoupper(trim(preg_replace('/\s+/', ' ', wp_strip_all_tags((string) $title))));
    $normalized_title = str_replace(['’', '‘'], "'", $normalized_title);
    $is_landing_title = (bool) preg_match('/^TELL\s+ME\s*(?:\.{3}|…)?\s*WHAT.?S\s+YOUR\s+TYPE\??$/', $normalized_title);
    ?>

    <?php if ($title) : ?>
      <?php if ($is_landing_title) : ?>
        <div class="page-header__landing-title">
          <h1 class="page-header__title">
            <span class="page-header__title-first">TELL ME ...</span>
            <span class="page-header__title-middle">WHAT'S YOUR</span>
            <span class="page-header__title-last">TYPE?</span>
          </h1>
          <?php if ($text) : ?>
            <div class="page-header__text"><?php echo wp_kses_post($text); ?></div>
          <?php endif; ?>
        </div>
      <?php else : ?>
        <h1 class="page-header__title"><?php echo esc_html($title); ?></h1>
        <?php if ($text) : ?>
          <div class="page-header__text"><?php echo wp_kses_post($text); ?></div>
        <?php endif; ?>
      <?php endif; ?>
    <?php elseif ($text) : ?>
      <div class="page-header__text"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if ($cta_url) : ?>
      <a class="page-header__cta" href="<?php echo esc_url($cta_url); ?>" target="<?php echo esc_attr($cta_target); ?>" rel="<?php echo esc_attr($cta_rel); ?>">
        <?php echo esc_html($cta_title ?: __('Get Started', 'projecttheme')); ?>
      </a>
    <?php endif; ?>
  </div>
</div>
