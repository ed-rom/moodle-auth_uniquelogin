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
 * Language strings for auth_uniquelogin (es_co).
 *
 * @package    auth_uniquelogin
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Inicio de sesión único';
$string['auth_uniquelogintitle'] = 'Inicio de sesión único';
$string['auth_uniquelogerror'] = 'Ya existe una sesión activa, por lo que no es posible iniciar sesión.';
$string['auth_uniquelogindescription'] = 'Este plugin garantiza que cada usuario tenga una sola sesión activa.<br /><br />Cada vez que un usuario inicia sesión correctamente, se cierran todas sus demás sesiones.<br /><br />';
$string['aplly_to_admin'] = 'Aplicar a administradores';
$string['configaplly_to_admin'] = 'Aplicar la restricción de inicio de sesión único a los usuarios con rol de administrador en el contexto del sistema.';
$string['aplly_to_teacher'] = 'Aplicar a docentes';
$string['configaplly_to_teacher'] = 'Aplicar la restricción de inicio de sesión único a los usuarios con rol de docente en cualquier curso de Moodle.';
