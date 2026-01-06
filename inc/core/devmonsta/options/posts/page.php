<?php

use Devmonsta\Libs\Posts;

class Page extends Posts
{

    public function register_controls()
    {
        $this->add_box([
            'id' => 'page_post_meta',
            'post_type' => 'page',
            'title' => esc_html__('Page Settings', 'portalmuhatu'),
        ]);
        /**
         * control for text input
         */

        $this->add_control( [
            'box_id' => 'page_post_meta',
            'type'   => 'switcher',
            'name'   => 'page_meta_show_banner',
            'value'  => 'yes',
            'label'  => esc_html__('Show banner?', 'portalmuhatu'),
            'desc'   => esc_html__('Show or hide the banner', 'portalmuhatu'),
            'left-choice'  => [
                'no' => esc_html__('No', 'portalmuhatu'),
            ],
            'right-choice' => [
                'yes' => esc_html__('Yes', 'wellnesscenter'),
            ],
        ]);

        $this->add_control( [
            'box_id' => 'page_post_meta',
            'type'   => 'switcher',
            'name'   => 'page_meta_show_breadcumb',
            'value'  => 'yes',
            'label'  => esc_html__('Show Breadcumb?', 'portalmuhatu'),
            'desc'   => esc_html__('Show or hide the breadcumb', 'portalmuhatu'),
            'left-choice'  => [
                'no' => esc_html__('No', 'portalmuhatu'),
            ],
            'right-choice' => [
                'yes' => esc_html__('Yes', 'portalmuhatu'),
            ],
        ]);

        $this->add_control([
            'box_id' => 'page_post_meta',
            'type'   => 'text',
            'name'   => 'header_title',
            'desc'   => esc_html__('Add your Page hero title', 'portalmuhatu'),
            'label'  => esc_html__('Banner Title', 'portalmuhatu'),
        ]);

        $this->add_control([
            'box_id' => 'page_post_meta',
            'type'   => 'upload',
            'name'   => 'header_image',
            'desc'   => esc_html__('Upload a page header image', 'portalmuhatu'),
            'label'  => esc_html__('Banner image', 'portalmuhatu'),
        ]);
    }
}
