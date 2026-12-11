<?php
/**
 * Bảng Đánh Giá V1226 (40 Dấu Hiệu) - Database & WP Admin Management
 *
 * @package Hieucon
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Tạo bảng wp_hieucon_v1226_checklists nếu chưa tồn tại
 */
function hieucon_install_v1226_checklist_table() {
    global $wpdb;
    $table_name      = $wpdb->prefix . 'hieucon_v1226_checklists';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        result_code varchar(64) NOT NULL DEFAULT '',
        share_url text DEFAULT NULL,
        child_age varchar(64) NOT NULL DEFAULT '',
        child_gender varchar(20) NOT NULL DEFAULT '',
        priority_groups varchar(255) NOT NULL DEFAULT '',
        scores_json text DEFAULT NULL,
        answers_json text DEFAULT NULL,
        zalo_clicked tinyint(1) NOT NULL DEFAULT 0,
        time_spent int(11) NOT NULL DEFAULT 0,
        device_info text DEFAULT NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY result_code (result_code)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_setup_theme', 'hieucon_install_v1226_checklist_table' );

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
 * 4. AJAX: Lưu kết quả (hoặc cập nhật trạng thái bấm Copy / Gửi Zalo)
 */
add_action( 'wp_ajax_hieucon_v1226_save_result', 'hieucon_ajax_v1226_save_result' );
add_action( 'wp_ajax_nopriv_hieucon_v1226_save_result', 'hieucon_ajax_v1226_save_result' );

function hieucon_ajax_v1226_save_result() {
    check_ajax_referer( 'hieucon_v1226_nonce', 'nonce' );

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';

    // Đảm bảo bảng tồn tại nếu mới update theme
    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) !== $table_name ) {
        hieucon_install_v1226_checklist_table();
    }

    $record_id    = isset( $_POST['record_id'] ) ? intval( $_POST['record_id'] ) : 0;
    $zalo_clicked = isset( $_POST['zalo_clicked'] ) ? ( intval( $_POST['zalo_clicked'] ) ? 1 : 0 ) : 0;

    // Nếu chỉ cập nhật trạng thái đã bấm Copy/Zalo cho record vừa lưu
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

    if ( $record_id > 0 ) {
        $wpdb->update(
            $table_name,
            [
                'result_code'     => $result_code,
                'share_url'       => $share_url,
                'child_age'       => $child_age,
                'child_gender'    => $child_gender,
                'priority_groups' => $priority_groups,
                'scores_json'     => wp_json_encode( $clean_scores ),
                'answers_json'    => wp_json_encode( $clean_answers ),
                'zalo_clicked'    => $zalo_clicked,
                'time_spent'      => $time_spent,
            ],
            [ 'id' => $record_id ],
            [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d' ],
            [ '%d' ]
        );
        wp_send_json_success( [ 'id' => $record_id ] );
    }

    $wpdb->insert(
        $table_name,
        [
            'result_code'     => $result_code,
            'share_url'       => $share_url,
            'child_age'       => $child_age,
            'child_gender'    => $child_gender,
            'priority_groups' => $priority_groups,
            'scores_json'     => wp_json_encode( $clean_scores ),
            'answers_json'    => wp_json_encode( $clean_answers ),
            'zalo_clicked'    => $zalo_clicked,
            'time_spent'      => $time_spent,
            'device_info'     => $device_info,
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s' ]
    );

    wp_send_json_success( [ 'id' => (int) $wpdb->insert_id ] );
}

/**
 * 5. Giao diện Trang Quản Trị WP Admin
 */
function hieucon_v1226_checklist_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'hieucon_v1226_checklists';

    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) !== $table_name ) {
        hieucon_install_v1226_checklist_table();
    }

    // Xử lý xóa bản ghi
    if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
        $del_id = intval( $_GET['id'] );
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'hieucon_v1226_del_' . $del_id ) ) {
            $wpdb->delete( $table_name, [ 'id' => $del_id ], [ '%d' ] );
            echo '<div class="notice notice-success is-dismissible"><p>Đã xóa bản ghi #' . esc_html( $del_id ) . '.</p></div>';
        }
    }

    // Phân trang & tìm kiếm
    $search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
    $paged    = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
    $per_page = 25;
    $offset   = ( $paged - 1 ) * $per_page;

    $where_sql = '1=1';
    $params    = [];
    if ( $search !== '' ) {
        $like      = '%' . $wpdb->esc_like( $search ) . '%';
        $where_sql = '(result_code LIKE %s OR child_age LIKE %s OR priority_groups LIKE %s)';
        $params    = [ $like, $like, $like ];
    }

    $total_items = $params
        ? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $where_sql", $params ) )
        : (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );

    $query_sql = "SELECT * FROM $table_name WHERE $where_sql ORDER BY id DESC LIMIT %d OFFSET %d";
    $rows      = $wpdb->get_results( $wpdb->prepare( $query_sql, array_merge( $params, [ $per_page, $offset ] ) ) );

    $total_all    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
    $total_zalo   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table_name WHERE zalo_clicked = 1" );
    $total_pages  = max( 1, (int) ceil( $total_items / $per_page ) );
    $schema       = hieucon_v1226_get_questions_schema();
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;gap:10px;">
            <span>Bảng Đánh Giá V1226 (40 Dấu Hiệu)</span>
        </h1>

        <style>
            .v1226-stats { display:flex; gap:16px; flex-wrap:wrap; margin:16px 0 20px; }
            .v1226-stat { background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:14px 20px; min-width:190px; }
            .v1226-stat b { display:block; font-size:24px; color:#002795; line-height:1.2; margin-top:4px; }
            .v1226-decoder { background:#fff; border:1px solid #c3c4c7; border-left:4px solid #002795; border-radius:6px; padding:14px 18px; margin-bottom:20px; }
            .v1226-decoder-row { display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; }
            .v1226-decoder input { flex:1; min-width:260px; max-width:620px; }
            .v1226-badge { display:inline-block; padding:2px 8px; border-radius:99px; font-size:11px; font-weight:700; }
            .v1226-lv0 { background:#eef2ff; color:#334155; }
            .v1226-lv1 { background:#fef3c7; color:#92400e; }
            .v1226-lv2 { background:#fee2e2; color:#991b1b; }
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

        <div class="v1226-stats">
            <div class="v1226-stat">Tổng lượt hoàn thành <b><?php echo esc_html( number_format_i18n( $total_all ) ); ?></b></div>
            <div class="v1226-stat">Đã bấm Copy / Gửi Zalo <b><?php echo esc_html( number_format_i18n( $total_zalo ) ); ?></b></div>
            <div class="v1226-stat">Tỷ lệ tương tác gửi <b><?php echo $total_all > 0 ? esc_html( round( ( $total_zalo / $total_all ) * 100 ) ) : 0; ?>%</b></div>
        </div>

        <div class="v1226-decoder">
            <strong>Giải mã nhanh link <code>#kq-...</code> từ Zalo</strong>
            <div class="v1226-decoder-row">
                <input type="text" id="v1226-hash-input" class="regular-text" placeholder="Dán link đầy đủ (https://.../#kq-...) hoặc chuỗi kq-..." />
                <button type="button" class="button button-primary" id="v1226-decode-btn">Giải mã &amp; Xem chi tiết</button>
            </div>
        </div>

        <form method="get" style="margin-bottom:14px; display:flex; gap:8px;">
            <input type="hidden" name="page" value="hieucon-v1226-checklist" />
            <input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Tìm theo mã kq-, tuổi hoặc nhóm ưu tiên..." class="regular-text" />
            <button type="submit" class="button">Tìm kiếm</button>
            <?php if ( $search !== '' ) : ?>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=hieucon-v1226-checklist' ) ); ?>" class="button">Xóa lọc</a>
            <?php endif; ?>
        </form>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:55px;">ID</th>
                    <th style="width:140px;">Thời gian</th>
                    <th style="width:120px;">Trẻ</th>
                    <th style="width:170px;">Nhóm ưu tiên</th>
                    <th>Điểm 8 nhóm (0–10)</th>
                    <th style="width:100px;">Gửi Zalo</th>
                    <th style="width:210px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( empty( $rows ) ) : ?>
                    <tr><td colspan="7">Chưa có lượt đánh giá nào được ghi nhận.</td></tr>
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
                                    <br><small style="color:#64748b;">Thời gian: <?php echo esc_html( $row->time_spent ); ?>s</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo esc_html( $row->child_age ?: '—' ); ?></strong><br>
                                <span><?php echo esc_html( $row->child_gender ?: '—' ); ?></span>
                            </td>
                            <td>
                                <?php if ( $row->priority_groups ) : ?>
                                    <span class="v1226-badge v1226-lv2"><?php echo esc_html( $row->priority_groups ); ?></span>
                                <?php else : ?>
                                    <span class="v1226-badge v1226-lv0">Ổn định</span>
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
                                <?php if ( (int) $row->zalo_clicked === 1 ) : ?>
                                    <span class="v1226-badge v1226-lv1">Đã bấm gửi</span>
                                <?php else : ?>
                                    <span style="color:#94a3b8;font-size:12px;">Chỉ xem</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button"
                                    class="button button-small button-primary v1226-view-btn"
                                    data-meta="<?php echo esc_attr( wp_json_encode( [
                                        'id'     => $row->id,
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

        function renderDetail(meta, scores, answers) {
            modalTitle.textContent = (meta.id ? 'Hồ sơ #' + meta.id + ' — ' : 'Giải mã kết quả — ') + (meta.age || '—') + ' | ' + (meta.gender || '—') + ' (' + (meta.date || '') + ')';
            let html = '';
            if (meta.url) {
                html += '<p style="margin-top:0;"><strong>Link biểu đồ:</strong> <a href="' + meta.url + '" target="_blank" rel="noopener">' + meta.url + '</a></p>';
            } else if (meta.code) {
                html += '<p style="margin-top:0;"><strong>Mã kết quả:</strong> <code>' + meta.code + '</code></p>';
            }
            SCHEMA.forEach((grp, gi) => {
                const sc = scores[gi] !== undefined ? scores[gi] : 0;
                const lv = sc >= 7 ? 2 : (sc >= 4 ? 1 : 0);
                const lvLabel = lv === 2 ? 'Ưu tiên hỗ trợ' : (lv === 1 ? 'Cần theo dõi' : 'Ổn định');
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
