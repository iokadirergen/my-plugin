<?php
/**
 * Plugin Name: My Plugin
 * Description: Developer style plugin
 * Version: 1.0.1
 */
 // Plugin Update Checker
require_once __DIR__ . '/includes/plugin-update-checker/plugin-update-checker.php';

$updateChecker = Puc_v4_Factory::buildUpdateChecker(
    'https://github.com/iokadirergen/my-plugin/',
    __FILE__,
    'my-plugin'
);