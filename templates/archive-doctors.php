<?php get_header();?>
<div class="doctors-archive">
  <div class="doctors-filters">
    <form action="<?php echo esc_url(home_url('/doctors'));?>">
      <?php
        $filters = [
          'specialization' => esc_html__('Specialization', 'doctors-plugin'),
          'city' => esc_html__('City:', 'doctors-plugin')
        ];
      ?>

      <?php foreach($filters as $filter_code => $filter_label):?>
      <div>
        <label for="filter_<?php echo $filter_code;?>"><?php echo $filter_label?></label>
        <select name="<?php echo $filter_code;?>" id="filter_<?php echo $filter_code;?>">
          <option value=""><?php esc_html_e('All', 'doctors-plugin');?></option>
          <?php
            $current_value = isset($_GET[$filter_code]) ? sanitize_text_field($_GET[$filter_code]) : '';
            $values = get_terms([
              'taxonomy' => $filter_code,
              'hide_empty' => true
            ]);
            foreach($values as $value) {
              printf(
                '<option value="%s" %s>%s</option>',
                esc_attr($value->slug),
                selected($current_value, $value->slug, false),
                esc_html($value->name)
              );
            }
          ?>
        </select>
      </div>
      <?php endforeach;?>

      <?php
        $current_sort = isset($_GET['sort']) ? $_GET['sort'] : '';
        $sort_scheme = [
          ['code' => '', 'name' => esc_html__('Default', 'doctors-plugin')],
          ['code' => 'rate', 'name' => esc_html__('Rating', 'doctors-plugin')],
          ['code' => 'price', 'name' => esc_html__('Price', 'doctors-plugin')],
          ['code' => 'exp', 'name' => esc_html__('Experience', 'doctors-plugin')]
        ];
      ?>
      <div>
        <label><?php esc_html_e('Sort by:', 'doctors-plugin');?></label>
        <select name="sort">
          <?php foreach($sort_scheme as $sort) {
            printf(
              '<option value="%s" %s>%s</option>',
              $sort['code'],
              selected($current_sort, $sort['code'], false),
              $sort['name']
            );
          }?>
        </select>
      </div>

      <button type="submit"><?php esc_html_e('Apply', 'doctors-plugin');?></button>
    </form>
  </div>

  <div class="doctors-list">
    <?php if (have_posts()):?>
      <?php while(have_posts()): the_post();?>
      <div class="doctor-card">
        <?php if (has_post_thumbnail()):?>
          <a href="<?php the_permalink();?>">
            <?php the_post_thumbnail('thumbnail', ['style' => 'width:100%; height: auto;']);?>
          </a>
        <?php endif;?>
        <h3><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
        <?php
          $post_id = get_the_ID();
          $spec = get_the_terms($post_id, 'specialization');
          if ($spec):
            $spec_names = array_slice(array_column($spec, 'name'), 0, 2);
        ?>
          <p>
            <b><?php esc_html_e('Specializations:', 'doctors-plugin');?></b>
            <?php echo implode(', ', $spec);?>
          </p>
        <?php endif;?>
        <?php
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
      </div>
      <?php endwhile;?>
    <?php else:?>
      <p><?php esc_html_e('Doctors not found', 'doctors-plugin');?></p>  
    <?php endif;?>
  </div>

  <?php if ($wp_query->max_num_pages > 1):?>
  <div class="pagination">
    <?php
      $pag_params = [
        'base' => @add_query_arg($_GET),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages,
        'prev_text' => __('Previous page', 'doctors-plugin'),
        'next_text' => __('Next page', 'doctors-plugin'),
        'type' => 'plain'
      ];

      echo paginate_links($pag_params);
    ?>
  </div>
  <?php endif;?>
</div>
<?php get_footer();?>