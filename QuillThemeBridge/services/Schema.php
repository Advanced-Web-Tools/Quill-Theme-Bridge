<?php

namespace QuillThemeBridge\services;

use dbms\DBMS;
use dbms\facade\Field;

final class Schema
{
    public static function install(int $packageId): void
    {
        $schema = DBMS::configure()->open()->schema();
        if (!$schema->sourceExists('quill_theme_bridge_link')) {
            $schema->define('quill_theme_bridge_link')->ownedBy($packageId)
                ->field(Field::VARCHAR('source_key', 190)->primary())
                ->field(Field::INT('theme_key'))
                ->field(Field::VARCHAR('theme_page_key', 64))
                ->field(Field::INT('quill_page_id')->index())
                ->create();
        }
        if (!$schema->sourceExists('quill_theme_bridge_recovery')) {
            $schema->define('quill_theme_bridge_recovery')->ownedBy($packageId)
                ->field(Field::INT('theme_key')->primary())
                ->field(Field::INT('previous_theme_key')->unique())
                ->field(Field::VARCHAR('theme_name', 190))
                ->create();
        }
    }
}
