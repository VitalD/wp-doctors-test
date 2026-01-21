<?php get_header();?>
<div class="doctors-single">
  <?php while(have_posts()): the_post(); ?>
    <h1><?php the_title(); ?></h1>

    <?php if (has_post_thumbnail()):?>
      <div class="doctor-thumb">
        <?php the_post_thumbnail('medium', ['style' => 'width:100%; height: auto;']); ?>
      </div>
    <?php endif;?>

    <?php if (get_the_excerpt()):?>
      <div class="doctor-excerpt">
        <?php the_excerpt();?>
      </div>
    <?php endif;?>

    <div class="doctor-content">
      <?php the_content();?>
    </div>

    <?php
      $post_id = get_the_ID();
      $exp = get_post_meta($post_id, '_doctor_exp', true);
      $price = get_post_meta($post_id, '_doctor_price', true);
      $rate = get_post_meta($post_id, '_doctor_rate', true);
    ?>

    <div class="doctor_meta">
      <p>
        <b><?php esc_html_e('Experience:', 'doctor-plugin');?></b>
        <?php echo esc_html($exp ?: '-');?> <?php if ($exp) { echo esc_html_e('years', 'doctor-plugin'); } ?>
      </p>
      <p>
        <b><?php esc_html_e('Price:', 'doctor-plugin');?></b>
        <?php echo esc_html($price ?: '-');?>
      </p>
      <p>
        <b><?php esc_html_e('Raiting:', 'doctor-plugin');?></b>
        <?php echo esc_html($rate ?: '0');?>/5
      </p>
    </div>

    <div class="doctor_taxonomies">
      <?php
        $spec = get_the_terms($post_id, 'specialization');
        $city = get_the_terms($post_id, 'city');
      ?>
      
      <?php if ($spec):?>
        <p>
          <b><?php echo esc_html__('Specializations:', 'doctors-plugin');?></b>
          <?php foreach($spec as $link):?>
            <a href="<?php echo esc_url(get_term_link($link));?>"><?php echo esc_html($term->name);?></a>
          <?php endforeach;?>
        </p>
      <?php endif;?>

      <?php if ($city):?>
        <p>
          <b><?php echo esc_html__('City:', 'doctors-plugin');?></b>
          <?php foreach($city as $link):?>
            <a href="<?php echo esc_url(get_term_link($link));?>"><?php echo esc_html($term->name);?></a>
          <?php endforeach;?>
        </p>
      <?php endif;?>
    </div>
  <?php endwhile;?>
</div>
<?php get_footer();?>