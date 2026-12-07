<?php
// ---- Edit these ----
const DB_HOST = 'localhost';
const DB_NAME = 'u528845774_new';
const DB_USER = 'u528845774_new';
const DB_PASS = 'Shyam@2026#';
const BASE_URL = '';          // '' for domain root, '/folder' if in a subfolder

mysqli_report(MYSQLI_REPORT_OFF);
function db() {
  static $c = null;
  if ($c === null) { $c = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); if (!$c->connect_errno) $c->set_charset('utf8mb4'); }
  return $c;
}
// Returns rows; empty array if DB is unavailable so pages never break.
function rows($sql, $types = '', $params = []) {
  $c = db(); if ($c->connect_errno) return [];
  $st = $c->prepare($sql); if (!$st) return [];
  if ($types) $st->bind_param($types, ...$params);
  $st->execute(); $r = $st->get_result();
  return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p = '') { return BASE_URL . '/' . ltrim($p, '/'); }
function asset($p) { return BASE_URL . '/assets/' . $p; }
