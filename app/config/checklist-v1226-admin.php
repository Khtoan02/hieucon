<?php
/**
 * Bảng Đánh Giá V1226 (40 Dấu Hiệu) - Database, Expert Device Tracking & WP Admin
 *
 * @package Hieucon
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Tạo / nâng cấp bảng wp_hieucon_v1226_checklists
 */
function hieucon_install_v1226_checklist_table() {
    global $wpdb;
    $table_name      = $wpdb->prefix . 'hieucon_v1226_checklists';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        result_code varchar(64) NOT NULL DEFAULT '',
        share_url text DEFAULT NULL,
        child_name varchar(120) NOT NULL DEFAULT '',
        child_age varchar(64) NOT NULL DEFAULT '',
        child_gender varchar(20) NOT NULL DEFAULT '',
        priority_groups varchar(255) NOT NULL DEFAULT '',
        scores_json text DEFAULT NULL,
        answers_json text DEFAULT NULL,
        zalo_clicked tinyint(1) NOT NULL DEFAULT 0,
        expert_viewed tinyint(1) NOT NULL DEFAULT 0,
        expert_viewed_at datetime DEFAULT NULL,
        expert_view_count int(11) NOT NULL DEFAULT 0,
        expert_device varchar(50) NOT NULL DEFAULT '',
        time_spent int(11) NOT NULL DEFAULT 0,
        device_info text DEFAULT NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY result_code (result_code)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    $cols = $wpdb->get_col( "SHOW COLUMNS FROM $table_name", 0 );
    if ( is_array( $cols ) ) {
        if ( ! in_array( 'child_name', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE $table_name ADD COLUMN child_name varchar(120) NOT NULL DEFAULT '' AFTER share_url" );
        }
        if ( ! in_array( 'expert_viewed', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE $table_name ADD COLUMN expert_viewed tinyint(1) NOT NULL DEFAULT 0 AFTER zalo_clicked" );
        }
        if ( ! in_array( 'expert_viewed_at', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE $table_name ADD COLUMN expert_viewed_at datetime DEFAULT NULL AFTER expert_viewed" );
        }
        if ( ! in_array( 'expert_view_count', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE $table_name ADD COLUMN expert_view_count int(11) NOT NULL DEFAULT 0 AFTER expert_viewed_at" );
        }
        if ( ! in_array( 'expert_device', $cols, true ) ) {
            $wpdb->query( "ALTER TABLE $table_name ADD COLUMN expert_device varchar(50) NOT NULL DEFAULT '' AFTER expert_view_count" );
        }
    }
}
add_action( 'after_setup_theme', 'hieucon_install_v1226_checklist_table' );

/**
 * Helper: Đảm bảo bảng và cột mới luôn sẵn sàng
 */
function hieucon_v1226_ensure_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    $cols       = $wpdb->get_col( "SHOW COLUMNS FROM $table_name", 0 );
    if ( empty( $cols ) || ! in_array( 'expert_viewed', $cols, true ) || ! in_array( 'child_name', $cols, true ) ) {
        hieucon_install_v1226_checklist_table();
    }
}

/**
 * Helper: Lấy / tạo mã kích hoạt thiết bị Chuyên gia
 */
function hieucon_v1226_get_expert_token( $regenerate = false ) {
    $token = get_option( 'hieucon_v1226_expert_token', '' );
    if ( $regenerate || empty( $token ) ) {
        $token = wp_generate_password( 24, false, false );
        update_option( 'hieucon_v1226_expert_token', $token, false );
    }
    return $token;
}

/**
 * Helper: Tìm URL trang đang gắn template Bang Danh Gia V1226
 */
function hieucon_v1226_get_landing_url() {
    $pages = get_pages( [
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/template-bang-danh-gia-v1226.php',
        'number'     => 1,
    ] );
    if ( ! empty( $pages ) ) {
        return get_permalink( $pages[0]->ID );
    }
    return home_url( '/bang-danh-gia/' );
}

/**
 * Helper: Phân loại nhanh thiết bị từ User-Agent
 */
function hieucon_v1226_detect_device_label( $ua ) {
    $ua = (string) $ua;
    if ( stripos( $ua, 'iPhone' ) !== false || stripos( $ua, 'iPad' ) !== false ) {
        return stripos( $ua, 'Zalo' ) !== false ? 'iPhone (Zalo)' : 'iPhone/iPad';
    }
    if ( stripos( $ua, 'Android' ) !== false ) {
        return stripos( $ua, 'Zalo' ) !== false ? 'Android (Zalo)' : 'Android';
    }
    if ( stripos( $ua, 'Windows' ) !== false ) {
        return 'Windows';
    }
    if ( stripos( $ua, 'Macintosh' ) !== false || stripos( $ua, 'Mac OS' ) !== false ) {
        return 'Mac';
    }
    return 'Khác';
}

/**
 * 2. Đăng ký Submenu trong WP Admin (dưới menu gộp hieucon-checklist-main)
 */
function hieucon_v1226_checklist_admin_menu() {
    add_submenu_page(
        'hieucon-checklist-main',
        'Đánh Giá V1226 (40 Dấu Hiệu)',
        'Đánh Giá V1226',
        'manage_options',
        'hieucon-v1226-checklist',
        'hieucon_v1226_checklist_admin_page'
    );
}
add_action( 'admin_menu', 'hieucon_v1226_checklist_admin_menu', 13 );

/**
 * 3. Định nghĩa 8 nhóm và 40 câu hỏi dùng chung cho Admin hiển thị chi tiết
 */
function hieucon_v1226_get_questions_schema() {
    return [
        [
            'name' => 'Tiêu hóa',
            'q'    => [
                'Đi ngoài khó khăn, phân khô cứng, phải rặn nhiều hoặc nhiều ngày mới đi.',
                'Cố nhịn đi ngoài, sợ đi vệ sinh, hoặc són phân ra quần dù đã tự đi được.',
                'Phân lỏng, nát, có nhầy, lẫn thức ăn chưa tiêu hoặc xen kẽ với táo bón.',
                'Đầy hơi, chướng bụng, hay ôm/vỗ bụng, gập người, tì bụng vào thành ghế, đồ vật.',
                'Ợ hơi, trào ngược, buồn nôn, hoặc khó chịu rõ rệt sau khi ăn một số món.',
            ],
        ],
        [
            'name' => 'Ăn uống',
            'q'    => [
                'Chỉ ăn lặp lại vài món quen thuộc, từ chối hẳn hoặc rất khó thử món mới.',
                'Kén thức ăn khắt khe theo màu sắc, mùi vị, hình dáng hoặc độ giòn, độ nhuyễn.',
                'Ngậm thức ăn lâu, khó nhai, khó nuốt hoặc dễ nôn ọe khi ăn đồ thô.',
                'Nhai hoặc nuốt những thứ không phải thức ăn như giấy, đất, tóc, vải.',
                'Bữa ăn kéo dài, căng thẳng, phải ép, dỗ hoặc xem điện thoại, tivi mới chịu ăn.',
            ],
        ],
        [
            'name' => 'Giấc ngủ',
            'q'    => [
                'Trằn trọc rất lâu (trên 30 phút) mới ngủ được, dù đã lên giường đến giờ ngủ.',
                'Thức giấc giữa đêm, nằm thức, chơi kéo dài hoặc rất khó ngủ lại.',
                'Thức dậy quá sớm so với giờ sinh hoạt chung và không thể ngủ lại.',
                'Ban ngày hay mệt mỏi, buồn ngủ, uể oải hoặc cáu kỉnh, khó chịu do ngủ kém.',
                'Ngủ không yên giấc: lăn lộn nhiều, nghiến răng, thở miệng, ngáy hoặc hay giật mình.',
            ],
        ],
        [
            'name' => 'Vận động',
            'q'    => [
                'Vụng về, dễ vấp ngã, giữ thăng bằng, chạy nhảy hoặc leo trèo kém hơn so với độ tuổi.',
                'Khó cầm thìa, cầm bút, cài cúc áo, tô vẽ hoặc viết chữ (chậm hơn so với độ tuổi).',
                'Cơ thể mềm, thiếu lực, nhanh mỏi khi vận động, hay tựa hoặc gục người khi ngồi.',
                'Đi nhón gót (kiễng chân) khi di chuyển, kể cả trên nền phẳng.',
                'Nháy mắt, nhún vai, giật mặt hoặc hắng giọng lặp lại không chủ ý.',
            ],
        ],
        [
            'name' => 'Hành vi',
            'q'    => [
                'Bùng nổ, la hét, ăn vạ hoặc ném, đập đồ và rất lâu mới dịu lại.',
                'Đánh, cắn, cấu hoặc giật tóc người khác khi bực bội hay bị từ chối.',
                'Tự đập đầu, tự cắn, tự cào hoặc tự đánh mình khi căng thẳng, khó chịu.',
                'Hoạt động liên tục, khó ngồi yên hoặc hành động bốc đồng so với độ tuổi.',
                'Khó duy trì tập trung, dễ xao nhãng, hay bỏ dở việc đang làm so với độ tuổi.',
            ],
        ],
        [
            'name' => 'Giác quan',
            'q'    => [
                'Bịt tai, khó chịu hoặc hoảng sợ trước tiếng ồn, tiếng máy móc hay nơi đông người.',
                'Rất khó chịu khi cắt tóc, gội đầu, đánh răng hoặc mặc một số chất liệu, mác quần áo.',
                'Ít biểu hiện đau hoặc phản ứng rất yếu khi bị ngã, va chạm mạnh hay trầy xước.',
                'Thích quay vòng, nhảy mạnh, ép chặt người, chui vào chỗ hẹp hoặc hay va đập vào đồ vật, người khác.',
                'Hay ngửi, liếm, gặm hoặc ngậm đồ vật, cổ áo, bút viết (nhưng không nuốt).',
            ],
        ],
        [
            'name' => 'Miễn dịch',
            'q'    => [
                'Hay ốm vặt (sốt, ho, sổ mũi) nhiều hơn so với độ tuổi, nhất là khi giao mùa hoặc đi học.',
                'Viêm tai giữa, viêm mũi họng hoặc viêm phế quản tái diễn nhiều lần, hay phải dùng kháng sinh.',
                'Viêm da cơ địa, chàm, khô ngứa da hoặc nổi mề đay khi đổi thời tiết, gặp bụi, lông thú.',
                'Hắt hơi, nghẹt mũi, dụi mũi/mắt kéo dài, có quầng thâm dưới mắt hoặc thở khò khè.',
                'Mỗi khi ốm, sốt hoặc dị ứng, trẻ cáu gắt, ngủ kém hoặc hành vi xấu đi rõ rệt.',
            ],
        ],
        [
            'name' => 'Cảm xúc',
            'q'    => [
                'Lo lắng, bồn chồn hoặc bám chặt người lớn khi sắp đi học, đi khám hay thay đổi lịch trình.',
                'Sợ hãi quá mức, né tránh nơi chốn, đồ vật hoặc tình huống vốn an toàn, bình thường.',
                'Cảm xúc lên xuống thất thường, đang vui bỗng khóc hoặc cáu gắt đột ngột không rõ lý do.',
                'Buồn bã, ủ rũ, thu mình hoặc giảm hứng thú với những việc, đồ chơi từng thích.',
                'Rất khó tự trấn an, bình tĩnh lại sau khi bị sợ hãi, thất vọng hoặc quá tải cảm xúc.',
            ],
        ],
    ];
}

/**
 * 4. AJAX: Lưu kết quả từ phụ huynh (hoặc cập nhật trạng thái bấm Copy / Gửi Zalo)
 */
add_action( 'wp_ajax_hieucon_v1226_save_result', 'hieucon_ajax_v1226_save_result' );
add_action( 'wp_ajax_nopriv_hieucon_v1226_save_result', 'hieucon_ajax_v1226_save_result' );

function hieucon_ajax_v1226_save_result() {
    check_ajax_referer( 'hieucon_v1226_nonce', 'nonce' );

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    hieucon_v1226_ensure_table();

    $record_id    = isset( $_POST['record_id'] ) ? intval( $_POST['record_id'] ) : 0;
    $zalo_clicked = isset( $_POST['zalo_clicked'] ) ? ( intval( $_POST['zalo_clicked'] ) ? 1 : 0 ) : 0;

    if ( $record_id > 0 && $zalo_clicked === 1 && empty( $_POST['answers_json'] ) ) {
        $wpdb->update(
            $table_name,
            [ 'zalo_clicked' => 1 ],
            [ 'id' => $record_id ],
            [ '%d' ],
            [ '%d' ]
        );
        wp_send_json_success( [ 'id' => $record_id, 'updated' => true ] );
    }

    $result_code     = isset( $_POST['result_code'] ) ? sanitize_text_field( wp_unslash( $_POST['result_code'] ) ) : '';
    $share_url       = isset( $_POST['share_url'] ) ? esc_url_raw( wp_unslash( $_POST['share_url'] ) ) : '';
    $child_name      = isset( $_POST['child_name'] ) ? sanitize_text_field( wp_unslash( $_POST['child_name'] ) ) : '';
    $child_age       = isset( $_POST['child_age'] ) ? sanitize_text_field( wp_unslash( $_POST['child_age'] ) ) : '';
    $child_gender    = isset( $_POST['child_gender'] ) ? sanitize_text_field( wp_unslash( $_POST['child_gender'] ) ) : '';
    $priority_groups = isset( $_POST['priority_groups'] ) ? sanitize_text_field( wp_unslash( $_POST['priority_groups'] ) ) : '';
    $time_spent      = isset( $_POST['time_spent'] ) ? max( 0, intval( $_POST['time_spent'] ) ) : 0;
    $device_info     = isset( $_POST['device_info'] ) ? sanitize_text_field( wp_unslash( $_POST['device_info'] ) ) : '';

    $raw_scores  = isset( $_POST['scores_json'] ) ? json_decode( wp_unslash( $_POST['scores_json'] ), true ) : [];
    $raw_answers = isset( $_POST['answers_json'] ) ? json_decode( wp_unslash( $_POST['answers_json'] ), true ) : [];

    if ( ! is_array( $raw_scores ) || count( $raw_scores ) !== 8 || ! is_array( $raw_answers ) || count( $raw_answers ) !== 40 ) {
        wp_send_json_error( [ 'message' => 'Dữ liệu đánh giá không hợp lệ.' ], 400 );
    }

    $clean_scores  = array_map( static function ( $v ) { return max( 0, min( 10, intval( $v ) ) ); }, $raw_scores );
    $clean_answers = array_map( static function ( $v ) { return max( 0, min( 2, intval( $v ) ) ); }, $raw_answers );

    $existing_id = 0;
    if ( $record_id > 0 ) {
        $existing_id = $record_id;
    } elseif ( $result_code !== '' ) {
        $existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table_name WHERE result_code = %s ORDER BY id DESC LIMIT 1", $result_code ) );
    }

    if ( $existing_id > 0 ) {
        $wpdb->update(
            $table_name,
            [
                'result_code'     => $result_code,
                'share_url'       => $share_url,
                'child_name'      => $child_name,
                'child_age'       => $child_age,
                'child_gender'    => $child_gender,
                'priority_groups' => $priority_groups,
                'scores_json'     => wp_json_encode( $clean_scores ),
                'answers_json'    => wp_json_encode( $clean_answers ),
                'zalo_clicked'    => $zalo_clicked,
                'time_spent'      => $time_spent,
            ],
            [ 'id' => $existing_id ],
            [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d' ],
            [ '%d' ]
        );
        wp_send_json_success( [ 'id' => $existing_id ] );
    }

    $wpdb->insert(
        $table_name,
        [
            'result_code'     => $result_code,
            'share_url'       => $share_url,
            'child_name'      => $child_name,
            'child_age'       => $child_age,
            'child_gender'    => $child_gender,
            'priority_groups' => $priority_groups,
            'scores_json'     => wp_json_encode( $clean_scores ),
            'answers_json'    => wp_json_encode( $clean_answers ),
            'zalo_clicked'    => $zalo_clicked,
            'time_spent'      => $time_spent,
            'device_info'     => $device_info,
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s' ]
    );

    wp_send_json_success( [ 'id' => (int) $wpdb->insert_id ] );
}

/**
 * 5. AJAX: Lưu vết ngầm khi Chuyên gia mở xem link #kq-... (Win / Mac / Điện thoại)
 */
add_action( 'wp_ajax_hieucon_v1226_track_expert_view', 'hieucon_ajax_v1226_track_expert_view' );
add_action( 'wp_ajax_nopriv_hieucon_v1226_track_expert_view', 'hieucon_ajax_v1226_track_expert_view' );

function hieucon_ajax_v1226_track_expert_view() {
    check_ajax_referer( 'hieucon_v1226_nonce', 'nonce' );

    $saved_token   = hieucon_v1226_get_expert_token();
    $client_token  = isset( $_POST['expert_token'] ) ? sanitize_text_field( wp_unslash( $_POST['expert_token'] ) ) : '';
    $cookie_token  = isset( $_COOKIE['hcg_expert_token'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['hcg_expert_token'] ) ) : '';
    $is_wp_expert  = current_user_can( 'edit_posts' );
    $is_token_ok   = ( $client_token !== '' && hash_equals( $saved_token, $client_token ) )
                  || ( $cookie_token !== '' && hash_equals( $saved_token, $cookie_token ) );

    if ( ! $is_wp_expert && ! $is_token_ok ) {
        wp_send_json_error( [ 'message' => 'Not an expert device' ], 403 );
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    hieucon_v1226_ensure_table();

    $result_code   = isset( $_POST['result_code'] ) ? sanitize_text_field( wp_unslash( $_POST['result_code'] ) ) : '';
    $share_url     = isset( $_POST['share_url'] ) ? esc_url_raw( wp_unslash( $_POST['share_url'] ) ) : '';
    $device_ua     = isset( $_POST['device_info'] ) ? sanitize_text_field( wp_unslash( $_POST['device_info'] ) ) : ( $_SERVER['HTTP_USER_AGENT'] ?? '' );
    $expert_device = hieucon_v1226_detect_device_label( $device_ua );
    $now_mysql     = current_time( 'mysql' );

    if ( $result_code === '' ) {
        wp_send_json_error( [ 'message' => 'Missing result_code' ], 400 );
    }

    $existing = $wpdb->get_row( $wpdb->prepare(
        "SELECT id, expert_view_count FROM $table_name WHERE result_code = %s ORDER BY id DESC LIMIT 1",
        $result_code
    ) );

    if ( $existing ) {
        $wpdb->update(
            $table_name,
            [
                'expert_viewed'     => 1,
                'expert_viewed_at'  => $now_mysql,
                'expert_view_count' => intval( $existing->expert_view_count ) + 1,
                'expert_device'     => $expert_device,
            ],
            [ 'id' => intval( $existing->id ) ],
            [ '%d', '%s', '%d', '%s' ],
            [ '%d' ]
        );
        wp_send_json_success( [ 'id' => intval( $existing->id ), 'mode' => 'updated' ] );
    }

    // Nếu chưa có trong DB (VD: khách làm offline rồi gửi link), tự giải mã & tạo bản ghi bù
    $child_age       = isset( $_POST['child_age'] ) ? sanitize_text_field( wp_unslash( $_POST['child_age'] ) ) : '';
    $child_gender    = isset( $_POST['child_gender'] ) ? sanitize_text_field( wp_unslash( $_POST['child_gender'] ) ) : '';
    $priority_groups = isset( $_POST['priority_groups'] ) ? sanitize_text_field( wp_unslash( $_POST['priority_groups'] ) ) : '';
    $raw_scores      = isset( $_POST['scores_json'] ) ? json_decode( wp_unslash( $_POST['scores_json'] ), true ) : [];
    $raw_answers     = isset( $_POST['answers_json'] ) ? json_decode( wp_unslash( $_POST['answers_json'] ), true ) : [];
    $clean_scores    = ( is_array( $raw_scores ) && count( $raw_scores ) === 8 ) ? array_map( 'intval', $raw_scores ) : [];
    $clean_answers   = ( is_array( $raw_answers ) && count( $raw_answers ) === 40 ) ? array_map( 'intval', $raw_answers ) : [];

    $wpdb->insert(
        $table_name,
        [
            'result_code'       => $result_code,
            'share_url'         => $share_url,
            'child_age'         => $child_age,
            'child_gender'      => $child_gender,
            'priority_groups'   => $priority_groups,
            'scores_json'       => wp_json_encode( $clean_scores ),
            'answers_json'      => wp_json_encode( $clean_answers ),
            'zalo_clicked'      => 1,
            'expert_viewed'     => 1,
            'expert_viewed_at'  => $now_mysql,
            'expert_view_count' => 1,
            'expert_device'     => $expert_device,
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%d', '%s' ]
    );

    wp_send_json_success( [ 'id' => (int) $wpdb->insert_id, 'mode' => 'created_from_link' ] );
}

/**
 * 5b. Định tuyến URL sạch /<slug-trang>/yyyy-mm-dd-xxxxxx (không cần #)
 */
add_action( 'template_redirect', 'hieucon_v1226_handle_slug_route', 1 );
function hieucon_v1226_handle_slug_route() {
    if ( is_admin() ) {
        return;
    }
    $req_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    if ( preg_match( '#^(.+)/(\d{4}-\d{2}-\d{2}-[a-z0-9]{6})$#i', $req_path, $m ) ) {
        $parent_path = $m[1];
        $code        = strtolower( $m[2] );
        $page        = get_page_by_path( $parent_path );
        if ( $page && get_post_meta( $page->ID, '_wp_page_template', true ) === 'page-templates/template-bang-danh-gia-v1226.php' ) {
            global $wp_query, $post;
            status_header( 200 );
            $wp_query->is_404            = false;
            $wp_query->is_page           = true;
            $wp_query->is_singular       = true;
            $wp_query->queried_object    = $page;
            $wp_query->queried_object_id = $page->ID;
            $post                        = $page;
            setup_postdata( $post );
            if ( ! defined( 'HIEUCON_V1226_RESULT_CODE' ) ) {
                define( 'HIEUCON_V1226_RESULT_CODE', $code );
            }
            include get_template_directory() . '/page-templates/template-bang-danh-gia-v1226.php';
            exit;
        }
    }
}

/**
 * 5c. Helper: Lấy bản ghi kết quả theo mã yyyy-mm-dd-xxxxxx
 */
function hieucon_v1226_get_result_by_code( $code ) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    hieucon_v1226_ensure_table();
    $code = strtolower( sanitize_text_field( $code ) );
    if ( $code === '' ) {
        return null;
    }
    return $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM $table_name WHERE result_code = %s ORDER BY id DESC LIMIT 1",
        $code
    ) );
}

/**
 * 6. Xuất CSV báo cáo Marketing
 */
add_action( 'admin_init', 'hieucon_v1226_handle_csv_export' );
function hieucon_v1226_handle_csv_export() {
    if ( ! isset( $_GET['page'], $_GET['action'] ) || $_GET['page'] !== 'hieucon-v1226-checklist' || $_GET['action'] !== 'export_csv' ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    check_admin_referer( 'hieucon_v1226_export_csv' );

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    hieucon_v1226_ensure_table();

    $date_from = isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : '';
    $date_to   = isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : '';
    $status    = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'all';

    $where  = [ '1=1' ];
    $params = [];
    if ( $date_from !== '' ) {
        $where[]  = 'DATE(created_at) >= %s';
        $params[] = $date_from;
    }
    if ( $date_to !== '' ) {
        $where[]  = 'DATE(created_at) <= %s';
        $params[] = $date_to;
    }
    if ( $status === 'expert_viewed' ) {
        $where[] = 'expert_viewed = 1';
    } elseif ( $status === 'zalo_clicked' ) {
        $where[] = 'zalo_clicked = 1';
    } elseif ( $status === 'view_only' ) {
        $where[] = 'zalo_clicked = 0 AND expert_viewed = 0';
    }

    $where_sql = implode( ' AND ', $where );
    $sql       = "SELECT * FROM $table_name WHERE $where_sql ORDER BY id DESC";
    $rows      = $params ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );

    header( 'Content-Type: text/csv; charset=UTF-8' );
    header( 'Content-Disposition: attachment; filename="bao-cao-v1226-' . date( 'Y-m-d' ) . '.csv"' );
    echo "\xEF\xBB\xBF";
    $out = fopen( 'php://output', 'w' );
    fputcsv( $out, [ 'ID', 'Thoi gian', 'Ten tre', 'Tuoi', 'Gioi tinh', 'Nhom uu tien', 'Bam gui Zalo', 'Chuyen gia da xem', 'Thoi gian CG xem', 'Thiet bi CG', 'Ma ket qua', 'Link ket qua' ] );
    foreach ( $rows as $r ) {
        fputcsv( $out, [
            $r->id,
            $r->created_at,
            $r->child_name,
            $r->child_age,
            $r->child_gender,
            $r->priority_groups,
            $r->zalo_clicked ? 'Co' : 'Khong',
            $r->expert_viewed ? 'Co' : 'Chua',
            $r->expert_viewed_at ?: '',
            $r->expert_device ?: '',
            $r->result_code,
            $r->share_url,
        ] );
    }
    fclose( $out );
    exit;
}

/**
 * 7. Giao diện Trang Quản Trị WP Admin
 */
function hieucon_v1226_checklist_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';
    hieucon_v1226_ensure_table();

    // Đổi mã kích hoạt thiết bị chuyên gia nếu được yêu cầu
    if ( isset( $_GET['action'], $_GET['_wpnonce'] ) && $_GET['action'] === 'regen_expert_token' ) {
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'hieucon_v1226_regen_token' ) ) {
            hieucon_v1226_get_expert_token( true );
            echo '<div class="notice notice-success is-dismissible"><p>Đã tạo mã kích hoạt thiết bị Chuyên gia mới. Vui lòng mở lại link mới trên 3 thiết bị (Win, Mac, Điện thoại).</p></div>';
        }
    }

    // Xử lý xóa bản ghi
    if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
        $del_id = intval( $_GET['id'] );
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'hieucon_v1226_del_' . $del_id ) ) {
            $wpdb->delete( $table_name, [ 'id' => $del_id ], [ '%d' ] );
            echo '<div class="notice notice-success is-dismissible"><p>Đã xóa bản ghi #' . esc_html( $del_id ) . '.</p></div>';
        }
    }

    $expert_token  = hieucon_v1226_get_expert_token();
    $activate_url  = add_query_arg( 'hc_expert', $expert_token, hieucon_v1226_get_landing_url() );
    $regen_url     = wp_nonce_url( admin_url( 'admin.php?page=hieucon-v1226-checklist&action=regen_expert_token' ), 'hieucon_v1226_regen_token' );

    // Bộ lọc
    $search    = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
    $date_from = isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : '';
    $date_to   = isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : '';
    $status    = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'all';
    $paged     = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
    $per_page  = 25;
    $offset    = ( $paged - 1 ) * $per_page;

    $where  = [ '1=1' ];
    $params = [];
    if ( $search !== '' ) {
        $like     = '%' . $wpdb->esc_like( $search ) . '%';
        $where[]  = '(result_code LIKE %s OR child_name LIKE %s OR child_age LIKE %s OR priority_groups LIKE %s)';
        $params   = array_merge( $params, [ $like, $like, $like, $like ] );
    }
    if ( $date_from !== '' ) {
        $where[]  = 'DATE(created_at) >= %s';
        $params[] = $date_from;
    }
    if ( $date_to !== '' ) {
        $where[]  = 'DATE(created_at) <= %s';
        $params[] = $date_to;
    }
    if ( $status === 'expert_viewed' ) {
        $where[] = 'expert_viewed = 1';
    } elseif ( $status === 'zalo_clicked' ) {
        $where[] = 'zalo_clicked = 1';
    } elseif ( $status === 'view_only' ) {
        $where[] = 'zalo_clicked = 0 AND expert_viewed = 0';
    }

    $where_sql   = implode( ' AND ', $where );
    $total_items = $params
        ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $where_sql", $params ) )
        : (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );

    $query_sql = "SELECT * FROM $table_name WHERE $where_sql ORDER BY id DESC LIMIT %d OFFSET %d";
    $rows      = $wpdb->get_results( $wpdb->prepare( $query_sql, array_merge( $params, [ $per_page, $offset ] ) ) );

    // Thống kê theo khoảng ngày đang lọc (hoặc toàn bộ)
    $stat_where  = [ '1=1' ];
    $stat_params = [];
    if ( $date_from !== '' ) {
        $stat_where[]  = 'DATE(created_at) >= %s';
        $stat_params[] = $date_from;
    }
    if ( $date_to !== '' ) {
        $stat_where[]  = 'DATE(created_at) <= %s';
        $stat_params[] = $date_to;
    }
    $sw_sql       = implode( ' AND ', $stat_where );
    $total_all    = $stat_params ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $sw_sql", $stat_params ) ) : (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
    $total_zalo   = $stat_params ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $sw_sql AND zalo_clicked = 1", $stat_params ) ) : (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE zalo_clicked = 1" );
    $total_expert = $stat_params ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $sw_sql AND expert_viewed = 1", $stat_params ) ) : (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE expert_viewed = 1" );

    $export_url = wp_nonce_url(
        add_query_arg(
            [
                'page'      => 'hieucon-v1226-checklist',
                'action'    => 'export_csv',
                'date_from' => $date_from,
                'date_to'   => $date_to,
                'status'    => $status,
            ],
            admin_url( 'admin.php' )
        ),
        'hieucon_v1226_export_csv'
    );

    $total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
    $schema      = hieucon_v1226_get_questions_schema();
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:10px;">
            <span>Bảng Đánh Giá V1226 (40 Dấu Hiệu)</span>
        </h1>

        <style>
            .v1226-stats { display:flex; gap:14px; flex-wrap:wrap; margin:16px 0 20px; }
            .v1226-stat { background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:14px 18px; min-width:185px; }
            .v1226-stat.highlight { border-color:#16a34a; background:#f0fdf4; }
            .v1226-stat b { display:block; font-size:24px; color:#002795; line-height:1.2; margin-top:4px; }
            .v1226-stat.highlight b { color:#15803d; }
            .v1226-box { background:#fff; border:1px solid #c3c4c7; border-left:4px solid #002795; border-radius:6px; padding:14px 18px; margin-bottom:16px; }
            .v1226-box.expert { border-left-color:#16a34a; }
            .v1226-row { display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; align-items:center; }
            .v1226-row input[type="text"] { flex:1; min-width:260px; max-width:620px; }
            .v1226-badge { display:inline-block; padding:2px 8px; border-radius:99px; font-size:11px; font-weight:700; }
            .v1226-lv0 { background:#eef2ff; color:#334155; }
            .v1226-lv1 { background:#fef3c7; color:#92400e; }
            .v1226-lv2 { background:#fee2e2; color:#991b1b; }
            .v1226-ok  { background:#dcfce7; color:#166534; }
            .v1226-scores { display:flex; flex-wrap:wrap; gap:4px; }
            .v1226-modal-bg { display:none; position:fixed; inset:0; background:rgba(15,23,42,.55); z-index:99999; align-items:center; justify-content:center; padding:20px; }
            .v1226-modal-bg.open { display:flex; }
            .v1226-modal { background:#fff; border-radius:12px; max-width:860px; width:100%; max-height:88vh; display:flex; flex-direction:column; box-shadow:0 20px 50px rgba(0,0,0,.25); }
            .v1226-modal-head { padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; }
            .v1226-modal-body { padding:18px 20px; overflow-y:auto; }
            .v1226-grp { border:1px solid #e2e8f0; border-radius:8px; margin-bottom:14px; overflow:hidden; }
            .v1226-grp-h { background:#f8fafc; padding:10px 14px; font-weight:700; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; }
            .v1226-q-row { padding:8px 14px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; gap:12px; font-size:13px; }
            .v1226-q-row:last-child { border-bottom:0; }
        </style>

        <!-- Phễu thống kê Marketing -->
        <div class="v1226-stats">
            <div class="v1226-stat">Tổng hoàn thành khảo sát <b><?php echo esc_html( number_format_i18n( $total_all ) ); ?></b></div>
            <div class="v1226-stat">Bấm nút Copy / Gửi Zalo <b><?php echo esc_html( number_format_i18n( $total_zalo ) ); ?></b></div>
            <div class="v1226-stat highlight">Chuyên gia đã xem (Lead thật) <b><?php echo esc_html( number_format_i18n( $total_expert ) ); ?></b></div>
            <div class="v1226-stat">Tỷ lệ Chuyên gia tiếp nhận <b><?php echo $total_all > 0 ? esc_html( round( ( $total_expert / $total_all ) * 100 ) ) : 0; ?>%</b></div>
        </div>

        <!-- Thiết lập 3 thiết bị Chuyên gia -->
        <div class="v1226-box expert">
            <strong>Thiết lập nhận diện 3 thiết bị Chuyên gia (Win / Mac / Điện thoại — không cần đăng nhập lại WP Admin)</strong>
            <p style="margin:4px 0 6px;color:#475569;font-size:13px;">
                Mở link dưới đây <strong>1 lần duy nhất</strong> trên trình duyệt máy Win, máy Mac, và gửi vào <em>Cloud của tôi</em> trên Zalo để bấm mở 1 lần trong app Zalo trên Điện thoại. Từ đó về sau, mỗi khi chuyên gia mở link <code>#kq-...</code> từ khách, hệ thống tự động đánh dấu <strong>Chuyên gia đã xem</strong>.
            </p>
            <div class="v1226-row">
                <input type="text" id="v1226-activate-url" class="regular-text" readonly value="<?php echo esc_attr( $activate_url ); ?>" />
                <button type="button" class="button button-primary" id="v1226-copy-activate">Copy link kích hoạt</button>
                <a href="<?php echo esc_url( $regen_url ); ?>" class="button" onclick="return confirm('Tạo mã mới sẽ hủy hiệu lực của link kích hoạt cũ trên các thiết bị. Tiếp tục?');">Đổi mã mới</a>
            </div>
        </div>

        <!-- Giải mã nhanh mã kết quả -->
        <div class="v1226-box">
            <strong>Tra cứu / Giải mã nhanh link kết quả</strong>
            <div class="v1226-row">
                <input type="text" id="v1226-hash-input" class="regular-text" placeholder="Dán link (https://.../2026-12-11-xxxxxx) hoặc mã 2026-12-11-xxxxxx..." />
                <button type="button" class="button button-primary" id="v1226-decode-btn">Xem chi tiết</button>
            </div>
        </div>

        <!-- Bộ lọc & Xuất CSV -->
        <form method="get" style="margin-bottom:14px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <input type="hidden" name="page" value="hieucon-v1226-checklist" />
            <input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Tìm tên trẻ, mã kq-, tuổi, nhóm..." style="min-width:220px;" />
            <label>Từ: <input type="date" name="date_from" value="<?php echo esc_attr( $date_from ); ?>" /></label>
            <label>Đến: <input type="date" name="date_to" value="<?php echo esc_attr( $date_to ); ?>" /></label>
            <select name="status">
                <option value="all" <?php selected( $status, 'all' ); ?>>Tất cả trạng thái</option>
                <option value="expert_viewed" <?php selected( $status, 'expert_viewed' ); ?>>Chuyên gia đã xem (Lead thật)</option>
                <option value="zalo_clicked" <?php selected( $status, 'zalo_clicked' ); ?>>Đã bấm Copy / Gửi Zalo</option>
                <option value="view_only" <?php selected( $status, 'view_only' ); ?>>Chỉ xem kết quả</option>
            </select>
            <button type="submit" class="button">Lọc dữ liệu</button>
            <a href="<?php echo esc_url( $export_url ); ?>" class="button button-secondary">Xuất CSV Marketing</a>
            <?php if ( $search !== '' || $date_from !== '' || $date_to !== '' || $status !== 'all' ) : ?>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=hieucon-v1226-checklist' ) ); ?>" class="button">Xóa lọc</a>
            <?php endif; ?>
        </form>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:52px;">ID</th>
                    <th style="width:130px;">Thời gian</th>
                    <th style="width:140px;">Thông tin trẻ</th>
                    <th style="width:155px;">Nhóm ưu tiên</th>
                    <th>Điểm 8 nhóm (0–10)</th>
                    <th style="width:155px;">Trạng thái / Lưu vết</th>
                    <th style="width:205px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( empty( $rows ) ) : ?>
                    <tr><td colspan="7">Chưa có lượt đánh giá nào phù hợp.</td></tr>
                <?php else : ?>
                    <?php foreach ( $rows as $row ) :
                        $scores  = json_decode( $row->scores_json, true ) ?: [];
                        $answers = json_decode( $row->answers_json, true ) ?: [];
                        $del_url = wp_nonce_url(
                            admin_url( 'admin.php?page=hieucon-v1226-checklist&action=delete&id=' . $row->id ),
                            'hieucon_v1226_del_' . $row->id
                        );
                        ?>
                        <tr>
                            <td>#<?php echo esc_html( $row->id ); ?></td>
                            <td>
                                <?php echo esc_html( date_i18n( 'd/m/Y H:i', strtotime( $row->created_at ) ) ); ?>
                                <?php if ( $row->time_spent > 0 ) : ?>
                                    <br><small style="color:#64748b;">Làm trong <?php echo esc_html( $row->time_spent ); ?>s</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ( ! empty( $row->child_name ) ) : ?>
                                    <strong><?php echo esc_html( $row->child_name ); ?></strong><br>
                                <?php endif; ?>
                                <span><?php echo esc_html( ( $row->child_age ?: '—' ) . ' · ' . ( $row->child_gender ?: '—' ) ); ?></span>
                            </td>
                            <td>
                                <?php if ( $row->priority_groups ) : ?>
                                    <span class="v1226-badge v1226-lv2"><?php echo esc_html( $row->priority_groups ); ?></span>
                                <?php else : ?>
                                    <span class="v1226-badge v1226-lv0">Ít dấu hiệu</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="v1226-scores">
                                    <?php foreach ( $schema as $idx => $grp ) :
                                        $sc  = isset( $scores[ $idx ] ) ? intval( $scores[ $idx ] ) : 0;
                                        $cls = $sc >= 7 ? 'v1226-lv2' : ( $sc >= 4 ? 'v1226-lv1' : 'v1226-lv0' );
                                        ?>
                                        <span class="v1226-badge <?php echo esc_attr( $cls ); ?>">
                                            <?php echo esc_html( $grp['name'] . ': ' . $sc ); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ( (int) $row->expert_viewed === 1 ) : ?>
                                    <span class="v1226-badge v1226-ok">Chuyên gia đã xem</span>
                                    <br><small style="color:#166534;">
                                        <?php echo esc_html( $row->expert_device ?: 'Thiết bị CG' ); ?>
                                        <?php if ( $row->expert_viewed_at ) : ?>
                                            · <?php echo esc_html( date_i18n( 'd/m H:i', strtotime( $row->expert_viewed_at ) ) ); ?>
                                        <?php endif; ?>
                                        <?php if ( (int) $row->expert_view_count > 1 ) : ?>
                                            (<?php echo esc_html( $row->expert_view_count ); ?> lần)
                                        <?php endif; ?>
                                    </small>
                                <?php elseif ( (int) $row->zalo_clicked === 1 ) : ?>
                                    <span class="v1226-badge v1226-lv1">Đã bấm gửi Zalo</span>
                                <?php else : ?>
                                    <span style="color:#94a3b8;font-size:12px;">Chỉ xem kết quả</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button"
                                    class="button button-small button-primary v1226-view-btn"
                                    data-meta="<?php echo esc_attr( wp_json_encode( [
                                        'id'     => $row->id,
                                        'name'   => $row->child_name,
                                        'age'    => $row->child_age,
                                        'gender' => $row->child_gender,
                                        'date'   => date_i18n( 'd/m/Y H:i', strtotime( $row->created_at ) ),
                                        'code'   => $row->result_code,
                                        'url'    => $row->share_url,
                                    ] ) ); ?>"
                                    data-scores="<?php echo esc_attr( wp_json_encode( $scores ) ); ?>"
                                    data-answers="<?php echo esc_attr( wp_json_encode( $answers ) ); ?>">
                                    Xem 40 câu
                                </button>
                                <?php if ( $row->share_url ) : ?>
                                    <a href="<?php echo esc_url( $row->share_url ); ?>" target="_blank" rel="noopener" class="button button-small">Biểu đồ</a>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( $del_url ); ?>" class="button button-small" style="color:#b91c1c;" onclick="return confirm('Xóa bản ghi #<?php echo esc_js( $row->id ); ?>?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ( $total_pages > 1 ) : ?>
            <div class="tablenav bottom">
                <div class="tablenav-pages">
                    <?php
                    echo paginate_links( [
                        'base'      => add_query_arg( 'paged', '%#%' ),
                        'format'    => '',
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;',
                        'total'     => $total_pages,
                        'current'   => $paged,
                    ] );
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="v1226-modal-bg" id="v1226-modal-bg">
        <div class="v1226-modal">
            <div class="v1226-modal-head">
                <h2 style="margin:0;font-size:17px;" id="v1226-modal-title">Chi tiết đánh giá</h2>
                <button type="button" class="button" id="v1226-modal-close">Đóng</button>
            </div>
            <div class="v1226-modal-body" id="v1226-modal-body"></div>
        </div>
    </div>

    <script>
    (function(){
        const SCHEMA = <?php echo wp_json_encode( $schema ); ?>;
        const LV_TXT = ['Không', 'Thỉnh thoảng', 'Thường xuyên'];
        const LV_CLS = ['v1226-lv0', 'v1226-lv1', 'v1226-lv2'];
        const modalBg = document.getElementById('v1226-modal-bg');
        const modalBody = document.getElementById('v1226-modal-body');
        const modalTitle = document.getElementById('v1226-modal-title');

        document.getElementById('v1226-copy-activate').addEventListener('click', () => {
            const inp = document.getElementById('v1226-activate-url');
            inp.select();
            navigator.clipboard?.writeText(inp.value).then(() => {
                alert('Đã copy link kích hoạt! Hãy mở link này 1 lần trên Win, Mac và trong app Zalo trên Điện thoại.');
            }).catch(() => {
                document.execCommand('copy');
                alert('Đã copy link kích hoạt!');
            });
        });

        function renderDetail(meta, scores, answers) {
            const namePart = meta.name ? (meta.name + ' — ') : '';
            modalTitle.textContent = (meta.id ? 'Hồ sơ #' + meta.id + ' — ' : 'Giải mã kết quả — ') + namePart + (meta.age || '—') + ' | ' + (meta.gender || '—') + ' (' + (meta.date || '') + ')';
            let html = '';
            if (meta.url) {
                html += '<p style="margin-top:0;"><strong>Link biểu đồ:</strong> <a href="' + meta.url + '" target="_blank" rel="noopener">' + meta.url + '</a></p>';
            } else if (meta.code) {
                html += '<p style="margin-top:0;"><strong>Mã kết quả:</strong> <code>' + meta.code + '</code></p>';
            }
            SCHEMA.forEach((grp, gi) => {
                const sc = scores[gi] !== undefined ? scores[gi] : 0;
                const lv = sc >= 7 ? 2 : (sc >= 4 ? 1 : 0);
                const lvLabel = lv === 2 ? 'Cần ưu tiên' : (lv === 1 ? 'Cần theo dõi' : 'Ít dấu hiệu');
                html += '<div class="v1226-grp"><div class="v1226-grp-h"><span>' + (gi + 1) + '. ' + grp.name + '</span><span class="v1226-badge ' + LV_CLS[lv] + '">' + sc + '/10 — ' + lvLabel + '</span></div>';
                grp.q.forEach((qText, qi) => {
                    const ans = answers[gi * 5 + qi] !== undefined ? answers[gi * 5 + qi] : 0;
                    html += '<div class="v1226-q-row"><span>' + qText + '</span><span class="v1226-badge ' + LV_CLS[ans] + '" style="flex-shrink:0;align-self:center;">' + LV_TXT[ans] + '</span></div>';
                });
                html += '</div>';
            });
            modalBody.innerHTML = html;
            modalBg.classList.add('open');
        }

        document.querySelectorAll('.v1226-view-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                renderDetail(
                    JSON.parse(btn.dataset.meta || '{}'),
                    JSON.parse(btn.dataset.scores || '[]'),
                    JSON.parse(btn.dataset.answers || '[]')
                );
            });
        });

        document.getElementById('v1226-decode-btn').addEventListener('click', () => {
            const raw = (document.getElementById('v1226-hash-input').value || '').trim();
            const newMatch = raw.match(/(\d{4}-\d{2}-\d{2}-[a-z0-9]{6})/i);
            if (newMatch) {
                const targetCode = newMatch[1].toLowerCase();
                const btn = Array.from(document.querySelectorAll('.v1226-view-btn')).find(b => {
                    try { return (JSON.parse(b.dataset.meta || '{}').code || '').toLowerCase() === targetCode; } catch (e) { return false; }
                });
                if (btn) { btn.click(); return; }
                window.location.href = '<?php echo esc_url( admin_url( 'admin.php?page=hieucon-v1226-checklist' ) ); ?>&s=' + encodeURIComponent(targetCode);
                return;
            }
            const hashMatch = raw.match(/(?:#)?(kq-[0-9a-z]{1,14}-[0-9a-z]{2}[nux][0-9a-z]{3,5})/i);
            if (!hashMatch) {
                alert('Không tìm thấy mã #kq-... hợp lệ trong chuỗi bạn dán.');
                return;
            }
            const codeStr = hashMatch[1].toLowerCase();
            const m = /^kq-([0-9a-z]{1,14})-([0-9a-z]{2})([nux])([0-9a-z]{3,5})$/.exec(codeStr);
            if (!m) { alert('Mã không đúng định dạng.'); return; }
            let n = 0n;
            for (const ch of m[1]) n = n * 36n + BigInt(parseInt(ch, 36));
            const a = new Array(40);
            for (let i = 39; i >= 0; i--) { a[i] = Number(n % 3n); n /= 3n; }
            if (n !== 0n) { alert('Mã giải mã không hợp lệ.'); return; }
            const mo = parseInt(m[2], 36);
            const y = Math.floor(mo / 12), r = mo % 12;
            const ageStr = [y ? y + ' tuổi' : '', r ? r + ' tháng' : ''].filter(Boolean).join(' ') || '—';
            const sexStr = m[3] === 'n' ? 'Nam' : (m[3] === 'u' ? 'Nữ' : '—');
            const d = new Date(parseInt(m[4], 36) * 864e5);
            const dateStr = String(d.getUTCDate()).padStart(2, '0') + '/' + String(d.getUTCMonth() + 1).padStart(2, '0') + '/' + d.getUTCFullYear();
            const scores = SCHEMA.map((_, gi) => a.slice(gi * 5, gi * 5 + 5).reduce((s, v) => s + v, 0));
            renderDetail({ age: ageStr, gender: sexStr, date: dateStr, code: codeStr, url: raw.startsWith('http') ? raw : '' }, scores, a);
        });

        document.getElementById('v1226-modal-close').addEventListener('click', () => modalBg.classList.remove('open'));
        modalBg.addEventListener('click', (e) => { if (e.target === modalBg) modalBg.classList.remove('open'); });
    })();
    </script>
    <?php
}
