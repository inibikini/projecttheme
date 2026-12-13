<?php
$greeting = get_sub_field('greeting');
$title = get_sub_field('title');
$text = get_sub_field('text');
$dark_background_video = get_sub_field('dark_background_video');
$light_background_video = get_sub_field('light_background_video');

if (empty($dark_background_video) && empty($light_background_video)) {
  $dark_background_video = get_sub_field('background_video');
  $light_background_video = $dark_background_video;
}

$get_background_video_data = static function ($video) {
  if (is_array($video) && !empty($video['url'])) {
    return [
      'url' => $video['url'],
      'type' => !empty($video['mime_type']) ? $video['mime_type'] : '',
    ];
  }

  if (is_numeric($video)) {
    return [
      'url' => wp_get_attachment_url($video),
      'type' => get_post_mime_type($video),
    ];
  }

  if (is_string($video) && $video !== '') {
    return [
      'url' => $video,
      'type' => '',
    ];
  }

  return null;
};

$dark_background_video_data = $get_background_video_data($dark_background_video);
$light_background_video_data = $get_background_video_data($light_background_video);
$background_video_url = $dark_background_video_data['url'] ?? $light_background_video_data['url'] ?? '';
$background_video_type = $dark_background_video_data['type'] ?? $light_background_video_data['type'] ?? '';
$cta = get_sub_field('cta');

$cta_url = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="page-header">
  <?php if ($background_video_url) : ?>
      <video
        class="page-header__video"
        src="<?php echo esc_url($background_video_url); ?>"
        <?php if ($background_video_type) : ?>type="<?php echo esc_attr($background_video_type); ?>"<?php endif; ?>
        <?php if ($dark_background_video_data) : ?>data-dark-src="<?php echo esc_url($dark_background_video_data['url']); ?>"<?php endif; ?>
        <?php if ($light_background_video_data) : ?>data-light-src="<?php echo esc_url($light_background_video_data['url']); ?>"<?php endif; ?>
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        aria-hidden="true"
        tabindex="-1"
      ></video>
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
