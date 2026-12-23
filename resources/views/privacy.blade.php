@php
    $sections = [
        'who' => ['title' => __('ui.pv_s1_title'), 'items' => [__('ui.pv_s1_1'), __('ui.pv_s1_2')]],
        'collect' => ['title' => __('ui.pv_s2_title'), 'items' => [__('ui.pv_s2_1'), __('ui.pv_s2_2'), __('ui.pv_s2_3'), __('ui.pv_s2_4')]],
        'why' => ['title' => __('ui.pv_s3_title'), 'items' => [__('ui.pv_s3_1'), __('ui.pv_s3_2'), __('ui.pv_s3_3'), __('ui.pv_s3_4')]],
        'keep' => ['title' => __('ui.pv_s4_title'), 'items' => [__('ui.pv_s4_1'), __('ui.pv_s4_2'), __('ui.pv_s4_3'), __('ui.pv_s4_4')]],
        'helpers' => ['title' => __('ui.pv_s5_title'), 'items' => [__('ui.pv_s5_1'), __('ui.pv_s5_2'), __('ui.pv_s5_3'), __('ui.pv_s5_4')]],
        'cookies' => ['title' => __('ui.pv_s6_title'), 'items' => [__('ui.pv_s6_1'), __('ui.pv_s6_2'), __('ui.pv_s6_3')]],
        'choices' => ['title' => __('ui.pv_s7_title'), 'items' => [__('ui.pv_s7_1'), __('ui.pv_s7_2'), __('ui.pv_s7_3')]],
    ];
    $pending = [__('ui.pv_p1'), __('ui.pv_p2'), __('ui.pv_p3'), __('ui.pv_p4')];
@endphp
<x-legal path="/privacy" :title="__('ui.pv_meta_title')" :description="__('ui.pv_meta_description')" :eyebrow="__('ui.pv_eyebrow')" :heading="__('ui.pv_title')" :intro="__('ui.pv_intro')" :notice="__('ui.pv_notice')" :sections="$sections" :pending="$pending" :pending-title="__('ui.pv_pending_title')" :pending-intro="__('ui.pv_pending_intro')" />
