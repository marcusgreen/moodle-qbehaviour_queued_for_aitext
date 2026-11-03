<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Version information for the queued_for_aitext question behaviour.
 *
 * @package    qbehaviour_queued_for_aitext
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'qbehaviour_queued_for_aitext';
$plugin->version   = 2026102900;
$plugin->release   = '1.0.0';
$plugin->requires  = 2024100700; // Moodle 4.5.
$plugin->maturity  = MATURITY_BETA;
$plugin->dependencies = [
    'qbehaviour_deferred_for_aitext' => ANY_VERSION,
    'qtype_aitext' => ANY_VERSION,
];
