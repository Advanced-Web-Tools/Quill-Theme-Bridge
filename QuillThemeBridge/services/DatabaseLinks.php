<?php
namespace QuillThemeBridge\services;

use dbms\facade\DataBase;
use dbms\query\Filter;
use QuillThemeBridge\api\LinkRepository;

final class DatabaseLinks implements LinkRepository
{
    public function __construct(private readonly DataBase $db) {}
    public function find(int $themeKey, string $themePageKey): ?int
    {
        $row = $this->db->source('quill_theme_bridge_link')->select(['quill_page_id'])
            ->whereEquals('source_key', Keys::source($themeKey, $themePageKey))->first();
        return $row === null ? null : (int) $row['quill_page_id'];
    }
    public function link(int $themeKey, string $themePageKey, int $quillPageId): void
    {
        if ($quillPageId < 1) throw new \InvalidArgumentException('Invalid Quill page ID.');
        // Primary source_key makes concurrent link attempts conflict atomically.
        $this->db->source('quill_theme_bridge_link')->insert([
            'source_key' => Keys::source($themeKey, $themePageKey), 'theme_key' => $themeKey,
            'theme_page_key' => $themePageKey, 'quill_page_id' => $quillPageId,
        ]);
    }
    public function unlink(int $themeKey, string $themePageKey, int $expectedQuillPageId): void
    {
        $this->db->source('quill_theme_bridge_link')->where(Filter::allOf(
            Filter::eq('source_key', Keys::source($themeKey, $themePageKey)),
            Filter::eq('quill_page_id', $expectedQuillPageId),
        ))->delete();
    }
}
