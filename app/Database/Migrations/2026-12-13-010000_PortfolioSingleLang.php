<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Single-language portfolio (English, Igniter best practice: one locale).
 * Collapses the *_en/*_id column pairs into single columns, keeping English.
 * Previous migration created the bilingual columns; this is the forward path
 * so existing dev/production databases migrate cleanly.
 */
class PortfolioSingleLang extends Migration
{
    private array $pairs = [
        'skills'       => ['name_en'],
        'projects'     => ['title_en', 'summary_en', 'description_en', 'role_en', 'highlights_en'],
        'experiences'  => ['role_en', 'description_en'],
        'testimonials' => ['role_en', 'message_en'],
    ];

    public function up()
    {
        foreach ($this->pairs as $table => $enCols) {
            foreach ($enCols as $en) {
                $base = substr($en, 0, -3); // strip _en
                $id   = $base . '_id';
                // Keep English content, drop the Indonesian twin.
                $this->db->query("ALTER TABLE \"{$table}\" RENAME COLUMN \"{$en}\" TO \"{$base}\"");
                $this->db->query("ALTER TABLE \"{$table}\" DROP COLUMN IF EXISTS \"{$id}\"");
            }
        }
    }

    public function down()
    {
        foreach ($this->pairs as $table => $enCols) {
            foreach ($enCols as $en) {
                $base = substr($en, 0, -3);
                $id   = $base . '_id';
                // Best-effort rollback: split back into nullable pairs, copy EN to both.
                $this->db->query("ALTER TABLE \"{$table}\" RENAME COLUMN \"{$base}\" TO \"{$en}\"");
                $this->db->query("ALTER TABLE \"{$table}\" ADD COLUMN IF NOT EXISTS \"{$id}\" TEXT NULL");
                $this->db->query("UPDATE \"{$table}\" SET \"{$id}\" = \"{$en}\" WHERE \"{$id}\" IS NULL");
            }
        }
    }
}
