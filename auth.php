<?php
/**
 * @author Emanuel Delgado
 * @license http://www.gnu.org/copyleft/gpl.html GNU Public License
 * @package moodle multiauth
 *
 * Authentication Plugin: Unique login
 *
 * Makes sure that each user can have only one active login session simultaneously.
 * This plugin is suited for versions of Moodle 1.9.x and above. It already addresses modifications
 * in database stored sessions such as table name and new field userid.
 *
 * 2010-05-13  File created.
 */

if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.');
}

require_once($CFG->libdir.'/authlib.php');

/**
 * Unique login authentication plugin.
 */
class auth_plugin_uniquelogin extends auth_plugin_base {

    protected $sessionstable;

    /**
     * Constructor.
     */
    public function __construct() {
        $this->authtype = 'uniquelogin';
        $this->config = get_config('auth/uniquelogin');
        if (empty($this->config->extencoding)) {
            $this->config->extencoding = 'utf-8';
        }
        $this->init();
    }

    /**
     * Class setup.
     *
     * @return bool Setup sucess
     */
    protected function init() {
        // Sessions table name since Moodle 2.0.
        $this->sessionstable = 'sessions';
    }

    /**
     * Returns true if the username and password work and false if they are
     * wrong or don't exist.
     *
     * @param string $username The username (with system magic quotes)
     * @param string $password The password (with system magic quotes)
     *
     * @return bool Authentication success or failure.
     */
    public function user_login($username, $password) {
        global $CFG;
        return false; //This plugin never authenticates successfully an user, it always defer to other auth plugin
    }

    /**
     * Method called when a user has a sucessfull login in any authentication plugin.
     *
     * @return bool Always returns true.
     */
    public function user_authenticated_hook(&$user, $username, $password) {
        $this->uniquelogin_logout_user($user->id,$user);
        return true;
    }

    /**
     * Searches for user sessions in database, identifies the ones that belong to user
     * identified by $userid and terminates those sessions.
     *
     * @param $userid
     * @return bool Always returns true.
     */
    protected function uniquelogin_logout_user($userid, $user) {
        global $DB, $CFG;

        // Skip administrators if not enabled.
        if (isset($CFG->auth_uniquelogin_aplly_to_admin) && $CFG->auth_uniquelogin_aplly_to_admin == 0) {
            if (has_capability('moodle/site:config', context_system::instance(), $user)) {
                return true;
            }
        }

        // Skip teachers (role ids 2, 3, 4) if not enabled.
        if (isset($CFG->auth_uniquelogin_aplly_to_teacher) && $CFG->auth_uniquelogin_aplly_to_teacher == 0) {
            $esprofesor = $DB->record_exists_select(
                'role_assignments',
                'roleid IN (2, 3, 4) AND userid = :userid',
                ['userid' => $userid]
            );
            if ($esprofesor) {
                return true;
            }
        }

        // Do not kill sessions during a forced password change.
        if (isset($_POST['newpassword1']) && $_POST['newpassword1'] != '') {
            return true;
        }

        // Kill previous sessions; the new one is not yet bound to the user.
        \core\session\manager::kill_user_sessions($userid);

        return true;
    }

    /**
     * This method ends a database session using the sesskey.
     *
     * Kept for backward compatibility; no longer used by this plugin.
     *
     * @param string $sessionKey
     * @return void
     */
    protected function uniquelogin_end_dbsession_by_sesskey($sessionKey) {
        global $DB;

        $DB->delete_records($this->sessionstable, ['sid' => $sessionKey]);
    }

	public function has_config() {return true;}

}
?>