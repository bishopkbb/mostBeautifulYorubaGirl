@php
    $sections = [
        'about' => ['title' => __('ui.tm_s1_title'), 'items' => [__('ui.tm_s1_1'), __('ui.tm_s1_2')]],
        'voting' => ['title' => __('ui.tm_s2_title'), 'items' => [__('ui.tm_s2_1'), __('ui.tm_s2_2'), __('ui.tm_s2_3'), __('ui.tm_s2_4'), __('ui.tm_s2_5')]],
        'tickets' => ['title' => __('ui.tm_s3_title'), 'items' => [__('ui.tm_s3_1'), __('ui.tm_s3_2'), __('ui.tm_s3_3'), __('ui.tm_s3_4'), __('ui.tm_s3_5')]],
        'payments' => ['title' => __('ui.tm_s4_title'), 'items' => [__('ui.tm_s4_1'), __('ui.tm_s4_2'), __('ui.tm_s4_3'), __('ui.tm_s4_4')]],
        'contestants' => ['title' => __('ui.tm_s5_title'), 'items' => [__('ui.tm_s5_1'), __('ui.tm_s5_2'), __('ui.tm_s5_3'), __('ui.tm_s5_4')]],
        'archive' => ['title' => __('ui.tm_s6_title'), 'items' => [__('ui.tm_s6_1'), __('ui.tm_s6_2')]],
        'fair' => ['title' => __('ui.tm_s7_title'), 'items' => [__('ui.tm_s7_1'), __('ui.tm_s7_2')]],
    ];
    $pending = [__('ui.tm_p1'), __('ui.tm_p2'), __('ui.tm_p3'), __('ui.tm_p4'), __('ui.tm_p5'), __('ui.tm_p6')];
@endphp
<x-legal path="/terms" :title="__('ui.tm_meta_title')" :description="__('ui.tm_meta_description')" :eyebrow="__('ui.tm_eyebrow')" :heading="__('ui.tm_title')" :intro="__('ui.tm_intro')" :notice="__('ui.tm_notice')" :sections="$sections" :pending="$pending" :pending-title="__('ui.tm_pending_title')" :pending-intro="__('ui.tm_pending_intro')" />
