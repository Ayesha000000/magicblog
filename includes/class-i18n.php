<?php
namespace Magic_Blog;

class I18n {
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'magicblog',
            false,
            dirname(dirname(plugin_basename(__FILE__))) . '/languages/'
        );
    }
}