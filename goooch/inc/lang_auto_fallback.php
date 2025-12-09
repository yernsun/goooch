<?php 
/**
 * Auto language fallback for Polylang
 * 
 * @package Goooch
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('pll_current_language')) {
    // Polylang not active
    return;
}

// enable auto fallback for main query configured in WP Admin
if (!get_option('goooch_enable_lang_fallback', false)) {
    return;
}

add_action('pre_get_posts', 'goooch_language_fallback_query', 999);

function goooch_language_fallback_query($query) {

    // 后台不要动
    if (is_admin()) return;

    // 必须是主查询 或 get_posts / WP_Query（不影响 Polylang 的语言切换器）
    if (!$query->is_main_query() && !$query->get('goooch_force_fallback')) {
        return;
    }

    // 没有 Polylang 则继续正常行为
    if (!function_exists('pll_current_language')) return;

    // 排除 search / feed / REST API 这些不应该处理的场景
    if ($query->is_search() || $query->is_feed() || defined('REST_REQUEST')) return;

    // 获取 post_type
    $post_type = $query->get('post_type');
    if (!$post_type) $post_type = 'post';

    // 默认为数组
    $post_types = is_array($post_type) ? $post_type : [$post_type];

    // 语言
    $default_lang = pll_default_language();
    $current_lang = pll_current_language();

    // STEP1：先获取默认语言的文章 IDs
    $base_ids = get_posts([
        'post_type'      => $post_types,
        'lang'           => $default_lang,
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'suppress_filters' => false,
    ]);

    if (empty($base_ids)) return;

    // STEP2：为每条内容做 fallback 映射
    $final_ids = [];

    foreach ($base_ids as $origin_id) {

        // 当前语言是否有翻译
        $translated_id = pll_get_post($origin_id, $current_lang);

        if ($translated_id) {
            $final_ids[] = $translated_id;
        } else {
            // fallback 到默认语言版本
            $final_ids[] = $origin_id;
        }
    }

    // 去重
    $final_ids = array_unique($final_ids);

    // 告诉 WP_Query：只显示这些 ID（手动控制排序）
    $query->set('post__in', $final_ids);
    $query->set('orderby', 'post__in');

    // 必须去掉 Polylang 默认语言过滤，否则 fallback 的默认语言会被过滤掉
    $query->set('lang', '');

    // 防止分页问题 → 我可以帮你扩展分页支持
    $query->set('posts_per_page', -1);

    return;
}